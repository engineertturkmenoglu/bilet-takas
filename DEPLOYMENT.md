# Canlı Sunucuya Taşıma (Laravel Sail + Docker)

Yerelde OrbStack + Sail ile çalıştırdığın yapıyı canlı sunucuda da **aynı şekilde** (Docker + Sail) kullanabilirsin. Sunucuda Docker kurulur, proje clone edilir, production `.env` ayarlanır ve Sail ile ayağa kaldırılır.

---

## Canlıda ayağa kaldırmak için — Baştan sona adımlar

Sunucuya SSH ile bağlanıp aşağıdakileri **sırayla** yap.

| # | Ne yapacaksın | Komut / işlem |
|---|----------------|----------------|
| 1 | Docker kur | `curl -fsSL https://get.docker.com -o get-docker.sh && sudo sh get-docker.sh && sudo usermod -aG docker $USER` → Çıkış yap, tekrar gir |
| 2 | Projeyi al | `cd /var/www` (veya başka dizin) → `git clone ...` veya dosyaları at |
| 3 | Proje klasörüne gir | `cd bilet-takas` |
| 4 | Composer | `docker run --rm -v "$(pwd):/app" -w /app composer:latest install --no-dev --optimize-autoloader --ignore-platform-reqs` |
| 5 | Sail izni | `chmod +x ./vendor/bin/sail ./vendor/laravel/sail/bin/sail` |
| 6 | .env oluştur | `cp .env.example .env` → `nano .env` |
| 7 | .env production değerleri | APP_ENV=production, APP_DEBUG=false, APP_URL=https://siteniz.com, DB_USERNAME=**sail**, DB_PASSWORD=güçlü şifre, WWWGROUP/WWWUSER=1000 |
| 8 | Key | `./vendor/bin/sail artisan key:generate` |
| 9 | Frontend | `npm ci && npm run build` (Node yoksa yerelde build edip `public/build` deploy et) |
| 10 | Konteynerleri başlat | `./vendor/bin/sail up -d --build` (dev profili yok) |
| 11 | Migrasyon + seeder + cache | `./vendor/bin/sail artisan migrate --force` → `./vendor/bin/sail artisan db:seed --force` → `config:cache` → `route:cache` → `view:cache` |
| 12 | Storage link | `./vendor/bin/sail artisan storage:link` |
| 13 | (İsteğe bağlı) Nginx + SSL | 80’de reverse proxy, domain’i konteynere yönlendir, certbot ile SSL |

Bu adımlardan sonra uygulama `APP_PORT` (varsayılan 80) üzerinden yanıt verir. Önüne Nginx koyup SSL kullanman önerilir.

---

## Özet: Yerel vs Canlı

| | Yerel (OrbStack) | Canlı sunucu |
|---|------------------|----------------|
| Docker | OrbStack | Docker Engine (Linux) |
| Başlatma | `COMPOSE_PROFILES=dev ./vendor/bin/sail up -d` | `./vendor/bin/sail up -d` |
| Dev araçları | Mailpit, phpMyAdmin açık | Kapalı (güvenlik) |
| .env | DB_HOST=mysql, APP_DEBUG=true | DB_HOST=mysql, APP_DEBUG=false, APP_ENV=production |

Aynı `docker-compose.yml` her iki ortamda da kullanılır. Mailpit ve phpMyAdmin `dev` profiline alındığı için canlıda sadece Laravel, MySQL ve Redis çalışır.

---

## Canlı sunucuda sırayla yapılacaklar

### 1. Sunucuda Docker kurulumu

Ubuntu/Debian örnek:

```bash
# Docker resmi kurulum scripti
curl -fsSL https://get.docker.com -o get-docker.sh
sudo sh get-docker.sh
sudo usermod -aG docker $USER
# Çıkış yapıp tekrar giriş yap (veya yeni terminal)
```

Docker Compose (v2) genelde Docker ile birlikte gelir. Kontrol: `docker compose version`

### 2. Projeyi sunucuya al

Git ile:

```bash
cd /var/www   # veya tercih ettiğin dizin
sudo git clone https://github.com/KULLANICI/bilet-takas.git
cd bilet-takas
sudo chown -R $USER:$USER .
```

Farklı yöntem (rsync, FTP, CI/CD) kullanıyorsan proje dosyalarının bu dizinde olması yeterli.

### 3. Composer bağımlılıkları (Sail dahil)

Sunucuda PHP/Composer yoksa Docker ile:

```bash
docker run --rm -v "$(pwd):/app" -w /app composer:latest install --no-dev --optimize-autoloader --ignore-platform-reqs
```

Varsa: `composer install --no-dev --optimize-autoloader`

### 4. Production .env

```bash
cp .env.example .env
nano .env   # veya vim
```

**Canlıda mutlaka ayarla:**

```env
APP_NAME="Bilet Takas"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://siteniz.com

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=bilet_takas
DB_USERNAME=sail
DB_PASSWORD=güçlü_bir_şifre

REDIS_HOST=redis
REDIS_PORT=6379

# Sunucudaki kullanıcı (genelde 1000)
WWWGROUP=1000
WWWUSER=1000
```

Ardından anahtar üret:

```bash
./vendor/bin/sail artisan key:generate
```

### 5. Frontend build

```bash
# Node gerekir; yoksa sunucuda node/nvm kur veya yerelde build edip public/build'i deploy et
npm ci
npm run build
```

### 6. Sail ile konteynerleri başlat

Canlıda **dev** profili kullanma (Mailpit/phpMyAdmin açılmaz):

```bash
./vendor/bin/sail up -d --build
```

### 7. Migrasyon, seeder ve cache

```bash
./vendor/bin/sail artisan migrate --force
./vendor/bin/sail artisan db:seed --force
./vendor/bin/sail artisan config:cache
./vendor/bin/sail artisan route:cache
./vendor/bin/sail artisan view:cache
```

### 8. İzinler

```bash
./vendor/bin/sail artisan storage:link
# Gerekirse: chmod -R 775 storage bootstrap/cache
```

Bu adımlardan sonra uygulama `APP_PORT` (varsayılan 80) üzerinden yanıt verir.

---

## Önüne reverse proxy (Nginx) koymak (önerilen)

Docker sadece 80’i dinliyorsa doğrudan erişilebilir. Daha güvenli ve SSL için Nginx reverse proxy kullan:

1. Sunucuda Nginx kur, sitenin domain’i için bir vhost tanımla.
2. Proxy pass’i `http://127.0.0.1:80` (veya `.env`’deki `APP_PORT`) yap.
3. SSL için Let’s Encrypt (örn. `certbot`) kullan.

Örnek Nginx location:

```nginx
location / {
    proxy_pass http://127.0.0.1:80;
    proxy_set_header Host $host;
    proxy_set_header X-Real-IP $remote_addr;
    proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
    proxy_set_header X-Forwarded-Proto $scheme;
}
```

---

## Güncelleme (deploy sonrası)

Kod çekince veya yeni deploy’da:

```bash
git pull
docker run --rm -v "$(pwd):/app" -w /app composer:latest install --no-dev --optimize-autoloader --ignore-platform-reqs
./vendor/bin/sail artisan migrate --force
./vendor/bin/sail artisan db:seed --force
./vendor/bin/sail artisan config:cache
./vendor/bin/sail artisan route:cache
npm ci && npm run build
./vendor/bin/sail up -d --build
```

---

## Yerelde dev araçlarını (Mailpit, phpMyAdmin) açmak

Canlıda kullanılmayan bu servisler yerelde `dev` profili ile açılır:

```bash
COMPOSE_PROFILES=dev ./vendor/bin/sail up -d
```

Böylece yerel = Sail + dev araçları, canlı = Sail + sadece Laravel, MySQL, Redis.
