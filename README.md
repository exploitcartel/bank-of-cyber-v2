# 🏦 Bank of Cyber — CTF Lab (wp2shell target)

Target i trajnimit CTF: **WordPress 6.9.4** (real, i pandryshuar, vulnerabël) i veshur me një temë demo "banking" me ngjyra të hapura, ekzekutuar në Docker, kundër zinxhirit **wp2shell**:

- **CVE-2026-63030** — REST API batch-route confusion (`/wp-json/batch/v1`)
- **CVE-2026-60137** — SQL Injection te `WP_Query` (`author__not_in`)

Të kombinuara → **RCE pre-autentikim** kundër një instalimi WordPress default. DB user-i merr privilegjet default të image-it mysql (`ALL ON wordpress.*`, pa `FILE` global) — pra modelon një host normal/të menaxhuar, ku zinxhiri mbetet SQLi read-only, jo drop webshell direkt me `INTO OUTFILE`.

> ⚠️ **VETËM PËR LAB TË IZOLUAR.** Kjo dobësi po shfrytëzohet aktivisht "in the wild". Mos e publiko këtë port ndaj internetit të hapur.

## Çfarë përmban repo-ja

```
bank-of-cyber/
├── docker-compose.yml       # db (mysql8) + wordpress (tag i zgjedhshëm) + setup (wp-cli one-shot)
├── themes/bank-of-cyber/    # Tema WordPress "Bank of Cyber" (light/blu)
│   ├── style.css
│   ├── header.php / footer.php
│   ├── front-page.php       # Ballina me hero + fake balance card
│   ├── page-about.php       # "Rreth Nesh" — leshi-preshi corporate fluff
│   └── page-contact.php     # "Na Kontaktoni"
├── setup/setup.sh           # Script wp-cli: instalim, aktivizim teme, faqe fake
├── install.sh               # (alternativë) instalim bare-metal LAMP në Ubuntu
└── README.md
```

Nuk përfshin asnjë exploit, PoC, apo flag — target-i është softuer **real** WordPress; sulmi e shkruajnë/gjejnë vetë studentët.

## Përdorimi (Docker — i rekomanduar)

```bash
git clone https://github.com/<username>/bank-of-cyber.git
cd bank-of-cyber

# Target vulnerabël (default) — running në port 80
docker compose up -d

# Për ta krahasuar me versionin e patch-uar
WP_TAG=7.0.2 docker compose up -d
```

`setup` service pret që WordPress të jetë gati dhe automatikisht: instalon site-in, aktivizon temën "Bank of Cyber", krijon faqet "Rreth Nesh" / "Na Kontaktoni", dhe fshin postimet mostër. Sajti hapet te **`http://<IP-e-Ubuntu>/`** (port 80 default).

Admin panel: `http://<IP>/wp-admin/` → `bocadmin` / `ChangeMe123!` (ndryshoje pas instalimit nëse do ta lësh gjatë).

**Shënim mbi "Hyr":** butoni/linku "Hyr" në navigim çon te një faqe fake, jo-funksionale (`/hyr`). Endpoint-i real i WordPress (`/wp-login.php`) mbetet me pamjen default të WordPress dhe s'është i lidhur askund në sajt — si në një instalim standard WordPress, është gjithmonë i aksesueshëm, por vetëm nëse dikush e shkruan/gjen direkt (p.sh. gjatë recon me `wpscan`/`gobuster`).

### Reset i lab-it (mes grupeve)

```bash
docker compose down -v   # fshin edhe volumet -> state krejt i pastër
docker compose up -d
```

### Nëse porti 80 është zënë në host

```bash
WP_PORT=8093 docker compose up -d
```

## Alternativa: instalim bare-metal (pa Docker)

Nëse preferon jo-container (p.sh. demonstrim me makinë Ubuntu të pastër, LAMP klasik):

```bash
sudo ./install.sh
```

Shiko komentet brenda `install.sh` — shkarkon WordPress 7.0.1 origjinal (pa patch) dhe e instalon me Apache/MariaDB.

## Aksesimi nga Kali

```bash
nmap -sn 192.168.x.0/24              # gjej IP-në e target-it
nmap -sV -p- 192.168.x.x
whatweb http://192.168.x.x/
wpscan --url http://192.168.x.x/ --enumerate vp,vt,u
```

Studentët duhet të:
1. Identifikojnë se sajti është WordPress dhe të nxjerrin versionin (6.9.4)
2. Kërkojnë dobësitë e njohura për atë version (wp2shell — CVE-2026-63030 / CVE-2026-60137)
3. Kuptojnë zinxhirin: route-confusion në `/wp-json/batch/v1` → SQLi te `WP_Query` → RCE
4. Shkruajnë/ndërtojnë vetë kërkesën HTTP shfrytëzuese dhe ta demonstrojnë RCE-në

## Shënim ligjor/etik

Kjo pako është ekskluzivisht për trajnim CTF në infrastrukturë që ju e zotëroni/administroni. Mos e përdor kundër sistemeve pa autorizim.
