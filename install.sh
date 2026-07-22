#!/usr/bin/env bash
#
# BANK OF CYBER — CTF Lab Installer
# ----------------------------------
# Installs a REAL, unmodified WordPress 7.0.1 (vulnerable to the wp2shell
# chain: CVE-2026-63030 + CVE-2026-60137) skinned with a fake "Bank of
# Cyber" banking theme, running on port 80 on Ubuntu.
#
# ⚠️  FOR ISOLATED CTF / TRAINING LABS ONLY.
#     Do NOT expose this host to the public internet. wp2shell is being
#     actively exploited in the wild as of July 2026 — this box WILL get
#     popped by internet scanners within minutes if bridged/port-forwarded.
#     Use a host-only / NAT / isolated VLAN between the Ubuntu target and
#     the Kali attacker box.
#
set -euo pipefail

WP_VERSION="7.0.1"
SITE_TITLE="Bank of Cyber"
SITE_URL="http://$(hostname -I | awk '{print $1}')"
DB_NAME="bankofcyber"
DB_USER="bankofcyber"
DB_PASS="$(openssl rand -hex 12)"
WP_ADMIN_USER="bocadmin"
WP_ADMIN_PASS="$(openssl rand -hex 8)"
WP_ADMIN_EMAIL="admin@bankofcyber.lab"
WEBROOT="/var/www/html"

echo "=================================================================="
echo " BANK OF CYBER — CTF Lab Installer"
echo " Target: WordPress ${WP_VERSION} (VULNERABLE - wp2shell chain)"
echo "=================================================================="

if [[ $EUID -ne 0 ]]; then
  echo "Ky script duhet të ekzekutohet me sudo/root." >&2
  exit 1
fi

echo "[1/9] Duke instaluar paketat (apache2, mariadb, php, wp-cli deps)..."
export DEBIAN_FRONTEND=noninteractive
apt-get update -y
apt-get install -y apache2 mariadb-server php php-mysql php-curl php-xml \
  php-mbstring php-zip php-gd libapache2-mod-php unzip wget curl openssl

echo "[2/9] Duke startuar shërbimet..."
systemctl enable --now apache2
systemctl enable --now mariadb

echo "[3/9] Duke krijuar databazën..."
mysql -u root <<SQL
CREATE DATABASE IF NOT EXISTS ${DB_NAME} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASS}';
GRANT ALL PRIVILEGES ON ${DB_NAME}.* TO '${DB_USER}'@'localhost';
FLUSH PRIVILEGES;
SQL

echo "[4/9] Duke shkarkuar WordPress ${WP_VERSION} (versioni i cenueshëm, i pinned)..."
cd /tmp
rm -rf wordpress wordpress.zip
wget -q "https://wordpress.org/wordpress-${WP_VERSION}.zip" -O wordpress.zip
unzip -q wordpress.zip

echo "[5/9] Duke instaluar WP-CLI..."
if ! command -v wp &>/dev/null; then
  curl -sO https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
  chmod +x wp-cli.phar
  mv wp-cli.phar /usr/local/bin/wp
fi

echo "[6/9] Duke vendosur WordPress në ${WEBROOT}..."
rm -rf "${WEBROOT}"
mkdir -p "${WEBROOT}"
cp -r wordpress/* "${WEBROOT}/"
chown -R www-data:www-data "${WEBROOT}"

echo "[7/9] Duke konfiguruar wp-config.php dhe instalimin (WP-CLI, jo-interaktiv)..."
cd "${WEBROOT}"
sudo -u www-data wp config create \
  --dbname="${DB_NAME}" --dbuser="${DB_USER}" --dbpass="${DB_PASS}" \
  --dbhost="localhost" --skip-check --path="${WEBROOT}"

sudo -u www-data wp core install \
  --url="${SITE_URL}" \
  --title="${SITE_TITLE}" \
  --admin_user="${WP_ADMIN_USER}" \
  --admin_password="${WP_ADMIN_PASS}" \
  --admin_email="${WP_ADMIN_EMAIL}" \
  --skip-email --path="${WEBROOT}"

echo "[8/9] Duke instaluar temën 'Bank of Cyber' dhe faqet fake..."
cp -r "$(dirname "$0")/wp-content-theme/bank-of-cyber" "${WEBROOT}/wp-content/themes/"
chown -R www-data:www-data "${WEBROOT}/wp-content/themes/bank-of-cyber"
sudo -u www-data wp theme activate bank-of-cyber --path="${WEBROOT}"

# Faqe fake (About/Info, Contact) + i vendosim About si front page kur duam
sudo -u www-data wp post create --path="${WEBROOT}" \
  --post_type=page --post_title="Rreth Nesh" --post_status=publish \
  --post_content='<h2>Banka juaj digjitale e besuar që nga 2019</h2><p>Bank of Cyber ofron llogari kursimi, transferta të menjëhershme dhe mbrojtje kundër mashtrimeve 24/7. Fondet tuaja sigurohen deri në 250.000€ nën skemën tonë të garancisë së depozitave (demo).</p><p>Ky është një sajt DEMO për qëllime trajnimi/CTF. Asnjë transaksion real nuk ndodh.</p>' \
  --page_template='page-about.php'

sudo -u www-data wp post create --path="${WEBROOT}" \
  --post_type=page --post_title="Na Kontaktoni" --post_status=publish \
  --post_content='<p>Qendra e Shërbimit ndaj Klientit: 0800-CYBER (demo)</p><p>Email: support@bankofcyber.lab</p><p>Adresa: Rruga e Bankave Nr. 1, Qyteti Demo</p>' \
  --page_template='page-contact.php'

# fshi mostrat default
sudo -u www-data wp post delete 1 2 --force --path="${WEBROOT}" 2>/dev/null || true

echo "[9/9] Duke siguruar Apache dëgjon në port 80..."
a2enmod rewrite >/dev/null
systemctl restart apache2

echo ""
echo "=================================================================="
echo " ✅ Bank of Cyber u instalua me sukses!"
echo "=================================================================="
echo " URL:              ${SITE_URL}"
echo " WP versioni:       ${WP_VERSION}  (VULNERABLE — wp2shell: CVE-2026-63030 + CVE-2026-60137)"
echo " Admin panel:       ${SITE_URL}/wp-admin/"
echo " Admin user:        ${WP_ADMIN_USER}"
echo " Admin pass:        ${WP_ADMIN_PASS}"
echo " DB name/user/pass: ${DB_NAME} / ${DB_USER} / ${DB_PASS}"
echo ""
echo " ⚠️  Ruaji këto kredenciale diku (p.sh. answer key për instruktorin)."
echo " ⚠️  Kjo makinë duhet të jetë e IZOLUAR nga interneti publik."
echo " ➡️  Nga Kali: hap në browser http://${SITE_URL#http://}/ dhe fillo recon."
echo "=================================================================="
