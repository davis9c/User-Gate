# UserGate

UserGate adalah layanan pusat untuk identity, authentication, application registry,
API key, dan audit keamanan.

## Mulai cepat

- [Instalasi dan overview](docs/README.md)
- [Menjalankan Docker](docs/DOCKER.md)
- [Instalasi aplikasi dari source](docs/README.md#instalasi-dari-source)

Setup web otomatis menjalankan migration dan seeding, kemudian membuat akun
`SUPER_ADMIN` pertama. Jangan commit `.env`.

## Docker: development dan produksi

Konfigurasi Compose dipisah menjadi satu base dan dua override, sehingga jalur
development tidak pernah mengubah jalur produksi:

| File | Isi |
|---|---|
| `docker-compose.yml` | Base: build image, nama container, restart policy |
| `docker-compose.dev.yml` | Development: mount `.env.dev`, port `8082`, network opsional |
| `docker-compose.prod.yml` | Produksi: mount `.env`, port `8081` |

### Development

Database di container Docker (MySQL ikut network `localnet`):

```bash
APP_NETWORK=localnet DEV_ENV_FILE=.env.dev.localnet \
docker compose -f docker-compose.yml -f docker-compose.dev.yml up -d
```

Database di mesin/CT lain (homelab, pakai IP):

```bash
APP_NETWORK=default DEV_ENV_FILE=.env.dev \
docker compose -f docker-compose.yml -f docker-compose.dev.yml up -d
```

Aplikasi terbuka di `http://localhost:8082/`.

- `DEV_ENV_FILE`: file environment yang di-mount ke container (default `.env.dev`).
- `APP_NETWORK`: network container app. `localnet` bila database berupa container
  di network tersebut, `default` (bridge biasa) bila database diakses lewat IP.
- `DEV_APP_PORT`: port host untuk development (default `8082`).

### Produksi

```bash
docker compose -f docker-compose.yml -f docker-compose.prod.yml up -d
```

Aplikasi terbuka di `http://localhost:8081/` (atau `APP_PORT`).

### Menghubungkan ke database container

Di dalam container, `127.0.0.1` menunjuk ke container itu sendiri, bukan ke
database. Isi `database.default.hostname` dengan **nama container database**,
bukan IP atau localhost.

Cari nama container dan alias yang terdaftar di network:

```bash
docker network inspect localnet
```

Lalu isi di `.env.dev.localnet`:

```ini
database.default.hostname = <nama-container-database>
database.default.port = 3306
```

Pertimbangan lain:

- Container database dan app harus berada di network yang sama. Bila belum:
  `docker network connect localnet <nama-container-database>`.
- Jangan pakai `127.0.0.1`; gunakan `host.docker.internal` hanya jika database
  berjalan di host.
- User MySQL harus mengizinkan koneksi dari container, misalnya
  `'user'@'%'` atau subnet container. User `'root'@'localhost'` akan ditolak.
- Port database tidak perlu di-publish ke host untuk akses antar-container.

Setiap mesin punya file `.env` sendiri (gitignored): server live memakai IP-nya,
homelab memakai IP CT MySQL, dan dev Docker memakai nama container.

Panduan Docker lebih lengkap: [docs/DOCKER.md](docs/DOCKER.md).

## Dokumentasi

### Internal

- [REST API](docs/API.md)
- [Authentication](docs/AUTHENTICATION.md)
- [Deployment produksi](docs/DEPLOYMENT.md)
- [Release checklist](docs/RELEASE_CHECKLIST.md)
- [Arsitektur sistem](docs/RancanganSistem.md)
- [Development phases](docs/DevelompmentPhase.md)

### Developer Integration (untuk AI)

> Upload file-file ini ke AI (ChatGPT, Claude, Copilot, dll.) sebagai bahan
> integrasi agar lebih mudah menghubungkan aplikasi Anda dengan UserGate.

- [Integration Guide](docs/Integrasi_User_Gate.md) — Panduan integrasi utama
- [API Quick Start](docs/API_QUICK_START.md) — Contoh kode PHP, JS, Python
- [API Reference](docs/API_REFERENCE_COMPLETE.md) — API reference lengkap
- [OAuth/OIDC Guide](docs/OAUTH_OIDC_GUIDE.md) — Panduan OAuth & SSO
- [SDK Patterns](docs/SDK_PATTERNS.md) — Pola integrasi umum
- [Troubleshooting](docs/TROUBLESHOOTING.md) — Debug & error handling

### Contoh Implementasi

- [PHP Integration](docs/EXAMPLES/php-integration.md) — Contoh lengkap PHP
- [JavaScript Integration](docs/EXAMPLES/javascript-integration.md) — Node.js, React, Vanilla JS
- [Python Integration](docs/EXAMPLES/python-integration.md) — Python, FastAPI, Flask
