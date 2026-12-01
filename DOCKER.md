# Laravel Sail + OrbStack ile Projeyi Çalıştırma

Bu proje **Laravel Sail** kullanıyor. Sail, Laravel’in resmi Docker geliştirme ortamıdır; OrbStack (veya Docker Desktop) ile birlikte çalışır.

---

## Baştan sona: Docker + Sail ile projeyi ayağa kaldırma

Sıfırdan veya temiz bir kurulumda aşağıdaki adımları **sırayla** uygula.

---

### Adım 1 — OrbStack’i aç
- OrbStack uygulamasını aç; Docker engine’in çalıştığından emin ol.
- (Docker Desktop kullanıyorsan onu aç.)

---

### Adım 2 — Proje klasörüne gir
```bash
cd /Users/tolunay/Desktop/Projects/bilet-takas
```
(Kendi proje yoluna göre değiştir.)

---

### Adım 3 — Composer bağımlılıklarını kur
Sail, `vendor` içinde gelir; önce `composer install` gerekir.

**Composer yüklü değilse** (örn. `composer: command not found`):
```bash
docker run --rm -v "$(pwd):/app" -w /app composer:latest install --ignore-platform-reqs
```

**Composer yüklüyse:**
```bash
composer install
```

---

### Adım 4 — Sail çalıştırma izni
İlk seferde gerekebilir:
```bash
chmod +x ./vendor/bin/sail && chmod +x ./vendor/laravel/sail/bin/sail
```

---

### Adım 5 — .env dosyasını kontrol et
Proje kökünde `.env` olmalı. Yoksa:
```bash
cp .env.example .env
```

`.env` içinde **Docker/Sail** için şunlar olsun:

| Değişken    | Değer |
|------------|--------|
| `DB_CONNECTION` | mysql |
| `DB_HOST`       | mysql |
| `DB_PORT`       | 3306 |
| `DB_DATABASE`   | bilet_takas |
| `DB_USERNAME`   | **sail** (root olmasın) |
| `DB_PASSWORD`   | password |
| `REDIS_HOST`    | redis |
| `WWWGROUP`      | 1000 |
| `WWWUSER`       | 1000 |

İsteğe bağlı: Host’ta 3306 meşgulse `.env`’e `FORWARD_DB_PORT=3307` ekle.

---

### Adım 6 — Konteynerleri başlat
**Mailpit + phpMyAdmin dahil** (yerel geliştirme):
```bash
COMPOSE_PROFILES=dev ./vendor/bin/sail up -d
```
**Sadece Laravel + MySQL + Redis:**
```bash
./vendor/bin/sail up -d
```
İlk seferde image build 2–5 dakika sürebilir.

---

### Adım 7 — MySQL’in hazır olmasını bekle
10–20 saniye bekle, sonra kontrol et:
```bash
./vendor/bin/sail ps -a
```
`mysql` satırında **Status** “Up” olmalı. “Exited” ise `./vendor/bin/sail logs mysql` ile hataya bak.

---

### Adım 8 — Uygulama anahtarı
`.env`’de `APP_KEY` boşsa:
```bash
./vendor/bin/sail artisan key:generate
```

---

### Adım 9 — Veritabanı migrasyonları
```bash
./vendor/bin/sail artisan migrate
```

### Adım 10 — Seeder'ları çalıştır
```bash
./vendor/bin/sail artisan db:seed
```
(Admin, test kullanıcı ve örnek bilet verileri eklenir.)

---

### Adım 11 — Frontend build (Vite)
```bash
npm install && npm run build
```

---

### Adım 12 — Tarayıcıdan aç
- **Uygulama:** http://localhost  
- **phpMyAdmin (tablolar):** http://localhost:8080 — Kullanıcı: `sail`, Şifre: `password`  
- **Mailpit:** http://localhost:8025  

Bu adımlardan sonra proje çalışır durumda olur.

**Canlı sunucuya taşımak için** → [DEPLOYMENT.md](DEPLOYMENT.md)

---

## İkinci (veya birden fazla) Sail projesi — Aynı anda çalıştırma

Birden fazla projeyi OrbStack + Sail ile aynı anda çalıştırmak istiyorsan **her proje farklı portlarda** olmalı; yoksa hepsi localhost:80’e çıkar ve çakışır.

### Ne yapmalısın?

- **Proje 1 (bu proje – bilet-takas):** Varsayılan portlar (80, 3307, 8080, 8025, 6379).
- **Proje 2:** Kendi klasöründe kendi `.env` ile **farklı portlar** ver.

### İkinci proje için .env örneği

İkinci projenin kökündeki `.env` dosyasında şunları **mutlaka değiştir** (Proje 1 ile çakışmasın):

```env
# Uygulama portu (Proje 1 = 80, Proje 2 = 81, Proje 3 = 82 ...)
APP_PORT=81

# Veritabanı portu (host tarafı; her proje farklı)
FORWARD_DB_PORT=3308

# Redis (her proje farklı)
FORWARD_REDIS_PORT=6380

# Vite (her proje farklı)
VITE_PORT=5174

# Mailpit (dev profili)
FORWARD_MAILPIT_PORT=1026
FORWARD_MAILPIT_DASHBOARD_PORT=8026

# phpMyAdmin
FORWARD_PHPMYADMIN_PORT=8081
```

Ayrıca `DB_DATABASE` her projede farklı olmalı (örn. `bilet_takas` ve `diger_proje`).

### Erişim adresleri (örnek)

| Proje   | Uygulama      | phpMyAdmin      | Mailpit   |
|--------|----------------|-----------------|-----------|
| Proje 1 | http://localhost      | http://localhost:8080 | http://localhost:8025 |
| Proje 2 | http://localhost:81   | http://localhost:8081 | http://localhost:8026 |

Yani **domain gibi** değil, **port ile** ayırıyorsun: `localhost:80`, `localhost:81`, `localhost:82`…

### Domain gibi APP_URL’den girmek (port yazmadan)

Tarayıcıda **http://bilet-takas.test** yazıp, APP_URL’deki gibi domain ile girmek istiyorsan:

---

**Tek proje (sadece bilet-takas):**

1. **/etc/hosts** dosyasını düzenle (bir kere):
   ```bash
   sudo nano /etc/hosts
   ```
   En alta ekle:
   ```text
   127.0.0.1  bilet-takas.test
   ```
   Kaydet (Ctrl+O, Enter, Ctrl+X).

2. **.env** içinde:
   ```env
   APP_URL=http://bilet-takas.test
   APP_PORT=80
   ```
   (Zaten 80 kullanıyorsan sadece APP_URL’i değiştir.)

3. Tarayıcıda aç: **http://bilet-takas.test**  
   Port yazmana gerek yok; 80 varsayılan.

---

**Birden fazla proje, hepsi domain gibi (port yok):**

Bu durumda 80 portunu **tek** bir reverse proxy kullanır; projeler 8080, 8081… portlarında çalışır.

1. **/etc/hosts** (her proje için bir satır):
   ```text
   127.0.0.1  bilet-takas.test
   127.0.0.1  diger-proje.test
   ```

2. **Proje 1 (.env):** `APP_PORT=8080`, `APP_URL=http://bilet-takas.test`  
   **Proje 2 (.env):** `APP_PORT=8081`, `APP_URL=http://diger-proje.test`  
   (Diğer portlar da projelere göre farklı: FORWARD_DB_PORT, vb.)

3. **Reverse proxy kur** (makinede Nginx veya Caddy, port 80’de):
   - `bilet-takas.test` → `http://127.0.0.1:8080`
   - `diger-proje.test` → `http://127.0.0.1:8081`

4. Tarayıcıda: **http://bilet-takas.test** ve **http://diger-proje.test**  
   İkisinde de adres çubuğunda port görünmez; APP_URL ile girmiş olursun.

**Caddy örnek config (Caddyfile):**
```text
bilet-takas.test {
    reverse_proxy localhost:8080
}
diger-proje.test {
    reverse_proxy localhost:8081
}
```

**Nginx örnek server blokları:**
```nginx
server {
    listen 80;
    server_name bilet-takas.test;
    location / { proxy_pass http://127.0.0.1:8080; proxy_set_header Host $host; proxy_set_header X-Real-IP $remote_addr; proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for; proxy_set_header X-Forwarded-Proto $scheme; }
}
server {
    listen 80;
    server_name diger-proje.test;
    location / { proxy_pass http://127.0.0.1:8081; proxy_set_header Host $host; proxy_set_header X-Real-IP $remote_addr; proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for; proxy_set_header X-Forwarded-Proto $scheme; }
}
```

Özet: **Tek proje** → hosts + APP_URL yeterli. **Çok proje ve hepsi domain gibi** → hosts + her projede farklı APP_PORT (8080, 8081…) + reverse proxy (80’de) ile domain’i ilgili porta yönlendirirsin; böylece APP_URL’den domain gibi girebilirsin.

---

## Sırayla ayağa kaldırmak için (kısa özet)

1. OrbStack’i aç  
2. `cd` ile proje klasörüne gir  
3. `composer install` (veya Docker ile composer komutu)  
4. `chmod +x ./vendor/bin/sail ./vendor/laravel/sail/bin/sail`  
5. `.env` kontrolü (DB_USERNAME=sail, DB_HOST=mysql, WWWGROUP/WWWUSER)  
6. `COMPOSE_PROFILES=dev ./vendor/bin/sail up -d`  
7. Birkaç saniye bekle  
8. `./vendor/bin/sail artisan key:generate` (gerekirse)  
9. `./vendor/bin/sail artisan migrate`  
10. `./vendor/bin/sail artisan db:seed`  
11. `npm install && npm run build`  
12. http://localhost

---

## Gereksinimler

- [OrbStack](https://orbstack.dev) kurulu ve çalışır durumda (veya Docker Desktop).
- Proje kökünde `.env` dosyası olmalı.
- `composer install` çalıştırılmış olmalı (Sail `vendor/bin/sail` içinde gelir).

## 1. .env Ayarları

Sail ile çalıştırırken `.env` içinde şunların olması gerekir:

```env
# Sail konteynerinde Laravel MySQL'e "mysql" host'u ile bağlanır (DB_USERNAME root olmamalı)
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=bilet_takas
DB_USERNAME=sail
DB_PASSWORD=password

# Sail için (macOS’ta genelde 1000)
WWWGROUP=1000
WWWUSER=1000
```

## 2. Konteynerleri Başlatma (Sail)

```bash
# Yerelde Mailpit + phpMyAdmin dahil
COMPOSE_PROFILES=dev ./vendor/bin/sail up -d

# Sadece Laravel + MySQL + Redis
./vendor/bin/sail up -d
```

İlk seferde image build edileceği için birkaç dakika sürebilir. İsterseniz `sail up -d --build` de kullanabilirsiniz.

## 3. İlk Kurulum (ilk seferde)

Konteynerler ayağa kalktıktan sonra:

```bash
# Bağımlılıklar (gerekirse)
./vendor/bin/sail composer install

# Uygulama anahtarı (yoksa)
./vendor/bin/sail artisan key:generate

# Veritabanı migrasyonları
./vendor/bin/sail artisan migrate

# Seeder'lar (Admin, test kullanıcı, örnek bilet)
./vendor/bin/sail artisan db:seed

# Frontend build (Vite; isteğe bağlı)
npm install && npm run build
```

## 4. Erişim Adresleri

| Servis       | Adres |
|-------------|--------|
| Laravel     | http://localhost (veya `APP_PORT` ile belirlediğiniz port) |
| **phpMyAdmin (veritabanı tabloları)** | http://localhost:8080 — Giriş: Sunucu `mysql`, kullanıcı/şifre `.env` içindeki `DB_USERNAME` / `DB_PASSWORD` |
| Mailpit UI  | http://localhost:8025 |

## 5. Sail ile Yararlı Komutlar

```bash
# Arka planda başlat
./vendor/bin/sail up -d

# Logları izle
./vendor/bin/sail logs -f

# Konteyner içinde shell
./vendor/bin/sail shell

# Artisan komutları
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan db:seed
./vendor/bin/sail artisan tinker

# Composer
./vendor/bin/sail composer install
./vendor/bin/sail composer require paket/adi

# Durdur
./vendor/bin/sail down

# Durdur + volume'ları sil (veritabanı sıfırlanır)
./vendor/bin/sail down -v
```

### Alias oluşturma (bir kere)

Terminalde şunu çalıştır (bir kere, proje klasöründe olmana gerek yok):

```bash
echo '' >> ~/.zshrc
echo '# Laravel Sail' >> ~/.zshrc
echo "alias sail='./vendor/bin/sail'" >> ~/.zshrc
echo 'alias sailup="COMPOSE_PROFILES=dev sail up -d"' >> ~/.zshrc
echo 'alias saildown="sail down"' >> ~/.zshrc
source ~/.zshrc
```

**Elle eklemek istersen** `~/.zshrc` dosyasının sonuna ekle:

```bash
# Laravel Sail
alias sail='./vendor/bin/sail'
alias sailup='COMPOSE_PROFILES=dev sail up -d'
alias saildown='sail down'
```

Kaydet, sonra `source ~/.zshrc` veya yeni terminal aç.

### Aç / Kapat komutları (alias sonrası)

Proje klasöründeyken (`cd .../bilet-takas`):

| Ne yapacaksın | Komut |
|----------------|--------|
| **Kapat** | `saildown` |
| **Aç** (Mailpit + phpMyAdmin dahil) | `sailup` |
| **Aç** (sadece Laravel + MySQL + Redis) | `sail up -d` |

## 6. Sorun Giderme

- **phpMyAdmin'de proje veritabanı (bilet_takas) görünmüyor:** MySQL volume ilk oluşurken veritabanı bazen oluşmaz. Konteynerler açıkken (sailup sonrası) şunu çalıştır:
  ```bash
  sail exec mysql mysql -u root -ppassword -e "CREATE DATABASE IF NOT EXISTS bilet_takas; CREATE USER IF NOT EXISTS 'sail'@'%' IDENTIFIED BY 'password'; GRANT ALL PRIVILEGES ON bilet_takas.* TO 'sail'@'%'; FLUSH PRIVILEGES;"
  ```
  Sonra phpMyAdmin’i yenile (F5); solda **bilet_takas** görünmeli. Giriş: kullanıcı `sail`, şifre `password`.
- **Port meşgul:** `.env` içinde `APP_PORT`, `FORWARD_DB_PORT` vb. değiştirerek farklı portlar kullanın.
- **Yetki hatası:** macOS’ta `WWWUSER` ve `WWWGROUP` için `id -u` ve `id -g` çıktılarını kullanın.
- **OrbStack çalışmıyor:** OrbStack uygulamasını açıp Docker engine’in çalıştığını kontrol edin.
- **Sail bulunamadı:** Önce adım 3’teki Composer bağımlılıklarını kurun.
- **`composer: command not found`:** Composer yüklü değilse adım 3’teki Docker komutunu kullanın:  
  `docker run --rm -v "$(pwd):/app" -w /app composer:latest install --ignore-platform-reqs`
- **`permission denied: ./vendor/bin/sail`:** Çalıştırma izni verin:  
  `chmod +x ./vendor/bin/sail && chmod +x ./vendor/laravel/sail/bin/sail`
