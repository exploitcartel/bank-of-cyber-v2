#!/bin/sh
set -e

echo "==> Duke pritur që WordPress të jetë gati për konfigurim..."
# Note: --url here is just a bootstrap default. The real site URL is resolved
# dynamically at runtime from the request Host header (see WORDPRESS_CONFIG_EXTRA
# in docker-compose.yml), so this works correctly regardless of which IP/port
# students actually use to reach the box.
until wp core is-installed --allow-root --path=/var/www/html 2>/dev/null; do
  if wp core install \
      --url="http://localhost" \
      --title="Bank of Cyber" \
      --admin_user="bocadmin" \
      --admin_password="ChangeMe123!" \
      --admin_email="admin@bankofcyber.lab" \
      --skip-email \
      --allow-root --path=/var/www/html 2>/dev/null; then
    echo "==> WordPress u instalua."
    break
  fi
  echo "==> Ende jo gati, riprovoj..."
  sleep 2
done

echo "==> Duke aktivizuar temën Bank of Cyber..."
wp theme activate bank-of-cyber --allow-root --path=/var/www/html

echo "==> Duke krijuar faqet fake (Rreth Nesh / Kontakt)..."
if ! wp post list --post_type=page --field=post_title --allow-root --path=/var/www/html | grep -q "Rreth Nesh"; then
  wp post create --allow-root --path=/var/www/html \
    --post_type=page --post_title="Rreth Nesh" --post_status=publish \
    --page_template='page-about.php' \
    --post_content='<h2>Banka juaj digjitale e besuar që nga 2019</h2><p>Bank of Cyber ofron llogari kursimi, transferta të menjëhershme dhe mbrojtje kundër mashtrimeve 24/7.</p><p>Ky është një sajt DEMO për qëllime trajnimi/CTF. Asnjë transaksion real nuk ndodh.</p>'
fi

if ! wp post list --post_type=page --field=post_title --allow-root --path=/var/www/html | grep -q "Na Kontaktoni"; then
  wp post create --allow-root --path=/var/www/html \
    --post_type=page --post_title="Na Kontaktoni" --post_status=publish \
    --page_template='page-contact.php' \
    --post_content='<p>Qendra e Shërbimit ndaj Klientit: 0800-CYBER (demo)</p><p>Email: support@bankofcyber.lab</p>'
fi

if ! wp post list --post_type=page --field=post_title --allow-root --path=/var/www/html | grep -q "Hap Llogari"; then
  wp post create --allow-root --path=/var/www/html \
    --post_type=page --post_title="Hap Llogari" --post_status=publish \
    --page_template='page-signup.php'
fi

if ! wp post list --post_type=page --field=post_title --allow-root --path=/var/www/html | grep -q "Lajme"; then
  wp post create --allow-root --path=/var/www/html \
    --post_type=page --post_title="Lajme" --post_status=publish \
    --page_template='page-blog.php'
fi

if ! wp post list --post_type=page --field=post_title --allow-root --path=/var/www/html | grep -q "^Hyr$"; then
  wp post create --allow-root --path=/var/www/html \
    --post_type=page --post_title="Hyr" --post_status=publish \
    --page_template='page-login.php'
fi

echo "==> Duke krijuar një lajm/postim normal (blog post)..."
if ! wp post list --post_type=post --field=post_title --allow-root --path=/var/www/html | grep -q "Bank of Cyber lançon shërbimin e ri të transfertave"; then
  wp post create --allow-root --path=/var/www/html \
    --post_type=post --post_title="Bank of Cyber lançon shërbimin e ri të transfertave" --post_status=publish \
    --post_content='<p>Bank of Cyber është krenare të njoftojë lançimin e shërbimit të ri të transfertave të menjëhershme, i disponueshëm tani për të gjithë klientët tanë. Me këtë përditësim, dërgimi dhe marrja e parave bëhet edhe më e shpejtë dhe më e sigurt se kurrë.</p><p>Klientët tani mund të kryejnë transferta brenda sekondave, 24 orë në ditë, 7 ditë në javë, pa asnjë komision të fshehur. Ky shërbim vjen si pjesë e angazhimit tonë të vazhdueshëm për të ofruar përvojën më të mirë të mundshme të banking-ut digjital.</p><p>Për më tepër, sistemi i ri përfshin monitorim shtesë kundër mashtrimeve, duke garantuar që çdo transaksion të jetë i mbrojtur me standardet më të larta të sigurisë.</p><p><em>(Sajt demo për qëllime CTF/trajnimi — asnjë transaksion real nuk ndodh.)</em></p>'
fi

echo "==> Duke pastruar postimet/faqet mostër default..."
wp post delete 1 2 --force --allow-root --path=/var/www/html 2>/dev/null || true

echo ""
echo "=================================================================="
echo " ✅ Bank of Cyber është gati."
echo " Admin panel:  http://<IP-e-Ubuntu>/wp-admin/  (ose http://localhost/wp-admin/ lokalisht)"
echo " Admin user:   bocadmin"
echo " Admin pass:   ChangeMe123!"
echo "=================================================================="
