# Vayupak Portable Docker Deployment

This document describes how to deploy the Vayupak e-Circular Portal using
Docker Compose inside the Ministry Monorepo (`feature/vayupak-monorepo` branch).

The architecture consists of four logical components:

| Service | Runtime | Internal Port | Host Exposure |
|---------|---------|---------------|---------------|
| frontend | PHP + Apache | 80 | `127.0.0.1:8080:80` |
| backend | Node.js 24 / Express | 3000 | `127.0.0.1:3000:3000` |
| db | PostgreSQL 18 | 5432 | None published |
| storage | External host directory (bind mount, read-only) | N/A | N/A |

The Ministry website at the repository root is **outside** this Compose deployment
and remains unchanged.

## 1. Required Software

- Docker Engine (Docker Desktop on Windows/macOS, or docker-ce on Linux)
- Docker Compose (v2, included with Docker Desktop)
- Git

No Node.js, PHP, or PostgreSQL needs to be installed on the host — all run in containers.

## 2. Repository Structure

```
C:\dev\ministry-monorepo/
├── docker-compose.yml          # Compose service definitions
├── .env.example                # Environment variable placeholders (copy to .env)
├── DEPLOYMENT.md               # This document
├── .gitignore                  # Git ignore rules (Ministry rules preserved)
├── backend/                    # Vayupak Backend (Node.js/Express)
│   ├── Dockerfile              # Backend container image
│   ├── .dockerignore           # Files excluded from backend image
│   ├── package.json
│   ├── server.js               # Entry point
│   ├── import-snapshot.js      # Snapshot import script (run separately)
│   ├── src/
│   │   ├── app.js              # Express app (routes mounted at /api and /api/v1)
│   │   └── config/database.js  # Fail-closed DB target validation (DB_TARGET_MODE)
│   └── database/migrations/001_initial_schema.sql
├── frontend/                   # Vayupak Frontend (PHP/Vanilla JS)
│   ├── Dockerfile              # Frontend container image
│   ├── docker/
│   │   └── apache-vhost.conf   # Apache config with /api reverse proxy
│   ├── index.php / index.html
│   ├── admin.php / admin.html
│   ├── director.php / director.html
│   ├── superadmin.php / superadmin.html
│   └── assets/                 # CSS, JS, images, data
└── (Ministry website files at root — preserved unchanged)
```

## 3. How to Prepare the `.env`

1. Copy the example file:
   ```sh
   copy .env.example .env        # Windows
   cp .env.example .env          # Linux/macOS
   ```
2. Edit `.env` and replace all placeholder values:
   - `DB_PASSWORD` — set a strong password for the `vayupak_app` database user.
   - `STORAGE_HOST_PATH` — set the absolute host path to your Canonical Storage
     directory where document files are stored directly (the `main/files`
     directory itself, not its parent).
   - `SNAPSHOT_HOST_PATH` — set the absolute host path to the directory containing
     the JSONL snapshot files (only needed for the separate import step).
   - `SNAPSHOT_ROOT` — (optional) set the path to the snapshot export directory
     containing the JSONL files, only needed for the separate import step.
3. **Never commit `.env` to version control.** It is already gitignored.

## 4. How to Supply Storage Files Externally

The Canonical Storage (16,074 files, ~13.52 GB) is **not** part of the Docker
image and **must not** be committed to Git.

1. Place the Storage payload on the host at the path specified by
   `STORAGE_HOST_PATH` in `.env`.
2. The directory must be `main/files` containing the document files directly.
3. The Compose file mounts this directory read-only into the Backend container
   at `/app/storage` (`STORAGE_ROOT=/app/storage`).
4. The Backend controller resolves document paths as
   `path.resolve(STORAGE_ROOT, filename)` where `file_path` is stored as
   `main/files/{filename}` in the database.
5. If the configured directory does not exist, the container will fail to start
   with a clear mount error. Storage is not silently created.

## 5. How to Provide the Snapshot Directory

The snapshot import script (`backend/import-snapshot.js`) reads JSONL files from
a directory configured via the `SNAPSHOT_ROOT` environment variable inside the
backend container:

- `tb_files_department.jsonl`
- `tb_files_category.jsonl`
- `tb_files_snapshot_20261118.jsonl`

The snapshot directory is mounted into the backend container at `/app/snapshot`
via the separate import Compose file (`docker-compose.import.yml`). The host
path is configured via `SNAPSHOT_HOST_PATH` in `.env`. Do not mount or read the
actual snapshot payload during normal operation. Provide it only when running
the separate import step.

The import path is configurable via `SNAPSHOT_ROOT` (replacing the previous
hardcoded NON4K-specific path). Inside the container, `SNAPSHOT_ROOT` is set to
`/app/snapshot` by `docker-compose.yml`.

## 6. How to Build the Images

```sh
docker compose build
```

This builds the `backend` and `frontend` images. The `db` service uses the
official `postgres:18-alpine` image (no build required).

## 7. How to Start the System

```sh
docker compose up -d
```

Startup order (enforced by `depends_on` with health checks):

1. `db` — PostgreSQL becomes healthy (`pg_isready`)
2. `backend` — runs the idempotent migration on startup, then starts listening;
   becomes healthy when `GET /api/health` returns HTTP 200
3. `frontend` — starts Apache; becomes healthy when `curl http://localhost:80/`
   succeeds

**Do not run `docker compose up` during this task** — this document describes
the procedure only; no containers were started.

## 8. How to Check Service Health

```sh
docker compose ps
docker compose logs backend
docker compose logs frontend
docker compose logs db
```

Health endpoints:

- Backend: `http://127.0.0.1:3000/api/health` (application health)
- Backend DB: `http://127.0.0.1:3000/api/health/db` (PostgreSQL connection health)
- Frontend: `http://localhost:8080/` (Apache serving the frontend)

## 9. How to Initialize the Database

The database (`vayupak_db`) and application user (`vayupak_app`) are created
automatically by the `db` container from `POSTGRES_DB` and `POSTGRES_USER`.

The schema migration runs automatically on Backend startup
(`database/migrations/001_initial_schema.sql`, all `IF NOT EXISTS` statements).
Migration failure prevents Backend startup.

**First-time database initialization** = Compose creates `vayupak_db` and
`vayupak_app`. This happens automatically on first `docker compose up`.

**Schema migration** = runs on every Backend startup; idempotent and safe to
repeat.

## 10. How to Import the Snapshot Separately

Snapshot import is a separate step, not part of normal startup:

1. Ensure the database and schema are initialized (steps 9 above).
2. Set `SNAPSHOT_HOST_PATH` in `.env` to the directory containing the JSONL files.
3. Run the import script inside the backend container using the import Compose
   file (which adds the read-only Snapshot mount):
   ```sh
   docker compose -f docker-compose.yml -f docker-compose.import.yml run --rm backend node import-snapshot.js
   ```
   Note: `docker compose run --rm` may start dependency services (such as the
   `db` container) if they are not already running. Only run this command when
   container startup is permitted.
   The script reads from `$SNAPSHOT_ROOT` (set to `/app/snapshot` inside the
   container), preserves legacy ID mapping, skips already-imported records (by
   `legacy_id`), and uses per-row transactions with rollback on error. It is
   safe to re-run.

**Snapshot import** = one-time data migration; run separately after schema
migration. Not executed during this task.

## 11. How to Stop the Services

```sh
docker compose down
```

This stops and removes containers but preserves the `vayupak_db_data` volume.

### ⚠️ Warning: `docker compose down -v` deletes the Database Volume

`docker compose down -v` deletes **all Named Volumes** managed by Compose,
including `vayupak_db_data`. This permanently removes the PostgreSQL data
stored inside the volume, including any data imported via Snapshot Import.

- `docker compose down` — stops and removes containers, **keeps** `vayupak_db_data`.
- `docker compose down -v` — stops and removes containers, **deletes** `vayupak_db_data`
  and all PostgreSQL data inside it.

Do **not** run `docker compose down -v` if you want to keep the database data.
Before deleting any volume, back up PostgreSQL and verify the backup is complete
and restorable (see Section 13).

```powershell
# หยุดระบบโดยเก็บ Database Volume
docker compose down

# คำสั่งอันตราย: ลบ Database Volume และข้อมูลภายใน
# ห้ามใช้หากยังต้องการเก็บข้อมูล
docker compose down -v
```

## 12. How to Preserve the Database Volume

The `vayupak_db_data` named volume persists PostgreSQL data across container
rebuilds and `docker compose down`/`up` cycles. The volume is mounted at
`/var/lib/postgresql` inside the `db` container (matching the official
postgres:18-alpine image layout; default PGDATA is `/var/lib/postgresql/18/docker`,
Docker VOLUME declares `/var/lib/postgresql`). No custom `PGDATA` override
is needed. To back it up:

```sh
docker compose exec db pg_dumpall -U vayupak_app > backup.sql
```

To restore:

```sh
docker compose exec -T db psql -U vayupak_app < backup.sql
```

## 13. How to Back Up and Restore PostgreSQL

**Back up:**
```sh
docker compose exec db pg_dumpall -U vayupak_app --clean > vayupak_backup.sql
```

**Restore:**
```sh
docker compose exec -T db psql -U vayupak_app -d vayupak_db < vayupak_backup.sql
```

## 14. How to Avoid Exposing PostgreSQL to the Host Network

- The `db` service publishes **no host port** (`ports:` is not defined for `db`).
- PostgreSQL is reachable only by the `backend` service via `db:5432` on the
  internal `vayupak-dev` bridge network.
- Host tools and other services cannot reach the containerized PostgreSQL.
- This is isolated from both host PostgreSQL instances (ports 5432 and 5433),
  which are never referenced by the containers.

## 15. How to Configure Deployment on Another Machine

1. Clone the `feature/vayupak-monorepo` branch to the target machine.
2. Copy `.env.example` to `.env` and configure `DB_PASSWORD`,
   `STORAGE_HOST_PATH`, and `SNAPSHOT_HOST_PATH` (if importing) for the
   target host.
3. Place the Canonical Storage payload at `STORAGE_HOST_PATH`.
4. Place the snapshot JSONL files at `SNAPSHOT_HOST_PATH` (if importing).
5. Run `docker compose build` then `docker compose up -d`.
6. Run the snapshot import separately if needed:
   ```sh
   docker compose -f docker-compose.yml -f docker-compose.import.yml run --rm backend node import-snapshot.js
   ```

The configuration uses no NON4K-specific paths, no hardcoded host IPs (except
`127.0.0.1` for port publishing), and no machine-specific values.

## 15.5. Ministry Website (Repository Root — Separate from Docker Compose)

The Ministry website at the repository root is **not** part of the Docker
Compose deployment. `docker compose up -d` starts only the `db`, `backend`, and
`frontend` services. The frontend service (PHP + Apache) serves the Vayupak
frontend from `/var/www/html` and proxies `/api` to `backend:3000/api` — it
does **not** serve the root Ministry PHP files.

To deploy the Ministry website on the target machine:

1. **Copy root-level PHP files** (excluding `.git/`, `.env`,
   `docker-compose*.yml`, `backend/`, `frontend/`) to a web server with PHP
   8.2+ support (Apache/Nginx + PHP-FPM).
2. **Configure the web server document root** to the directory containing the
   Ministry PHP files.
3. The Ministry website is a standalone PHP application; see `includes/config.php`
   for its site configuration and `includes/db_mongo.php` for its database
   connection settings (do not expose credentials).
4. The Ministry website and the Vayupak app have **separate hosting lifecycles**
   (see Section 17).

### Files and Directories to Copy

| Include | Exclude |
|---------|---------|
| All root-level `*.php` files | `.git/` |
| `includes/` (config.php, db_mongo.php, header.php, search_data.php) | `.env` |
| `assets/css/`, `assets/js/` | `docker-compose*.yml` |
| `img/` | `backend/` |
| `visitor_stats.json` (write access needed) | `frontend/` |

### Dependencies

- PHP 8.2 or higher
- MongoDB PHP Driver (`ext-mongodb`) — used directly via `MongoDB\Driver\*`
  classes, not via Composer library
- Web server: Apache with PHP-FPM, or Nginx with PHP-FPM
- Session support (PHP sessions enabled)
- Write access to `visitor_stats.json` (visitor counter)
- Network access to MongoDB Atlas (for news/articles)

### Credential Setup (Ministry Website)

The Ministry website requires two environment variables that must be set before
the application can function. These are **not** part of Docker Compose — they
must be configured in the web server environment where the Ministry PHP files
are deployed:

1. **`MONGO_URI`** — MongoDB Atlas connection URI for the Ministry website
   (used by `includes/db_mongo.php`). Set this in the web server environment
   or in a `.env` file that is loaded before the PHP application starts.
   Example placeholder: `REQUIRED-replace-with-your-mongodb-uri` (see
   `.env.example`).

2. **`ADMIN_USERNAME`** — Admin username for Ministry website login
   (used by `admin_login.php`).

3. **`ADMIN_PASSWORD`** — Admin password for Ministry website login
   (used by `admin_login.php`).

If `MONGO_URI` is not set, the Ministry website will display a generic error
message and will not connect to MongoDB. If `ADMIN_USERNAME` or
`ADMIN_PASSWORD` is not set, admin login will not succeed.

Never commit real credentials to version control. `.env` is already gitignored.

### Setting Environment Variables in Apache / PHP-FPM

Because the Ministry website is served by a standalone PHP web server (not Docker
Compose), environment variables must be configured in the web server runtime:

**Apache with mod_php:**
- Add to your VirtualHost or `.htaccess` (if `AllowOverride` permits):
  ```
  SetEnv MONGO_URI REQUIRED-replace-with-your-mongodb-uri
  SetEnv ADMIN_USERNAME REQUIRED-replace-with-your-admin-username
  SetEnv ADMIN_PASSWORD REQUIRED-replace-with-your-admin-password
  ```

**Apache with PHP-FPM (proxy_fcgi):**
- `PassEnv` imports variables from the OS environment of the Apache process into Apache's own environment.
- `SetEnv` defines Apache internal environment variables, which may be passed to CGI/SSI according to Apache's mechanisms.
- Do not describe `PassEnv` as passing `SetEnv` values directly to PHP-FPM. For PHP-FPM, use pool `env[]` directives or FastCGI environment parameters as appropriate for your configuration.
  ```
  SetEnv MONGO_URI REQUIRED-replace-with-your-mongodb-uri
  SetEnv ADMIN_USERNAME REQUIRED-replace-with-your-admin-username
  SetEnv ADMIN_PASSWORD REQUIRED-replace-with-your-admin-password
  PassEnv MONGO_URI ADMIN_USERNAME ADMIN_PASSWORD
  ```

**PHP-FPM pool configuration:**
- Add to the pool `.conf` file (e.g. `/etc/php/8.2/fpm/pool.d/www.conf`):
  ```
  env[MONGO_URI] = REQUIRED-replace-with-your-mongodb-uri
  env[ADMIN_USERNAME] = REQUIRED-replace-with-your-admin-username
  env[ADMIN_PASSWORD] = REQUIRED-replace-with-your-admin-password
  ```

**Restart / reload requirement:**
- Whether a web server or PHP-FPM restart or reload is needed depends on where the environment variables are defined and which PHP SAPI is in use. Verify your actual Apache/PHP-FPM configuration before making changes.

All examples above use placeholders only. Replace with real values before
deployment and never commit them to version control.

### MongoDB Connection Persistence

The MongoDB PHP Driver (`ext-mongodb`) version 1.2.0 and later can persist the
libmongoc client within a PHP worker process. Creating a new
`MongoDB\Driver\Manager` instance in each PHP request does not necessarily create
a new client or connection every time. Clients using the same URI and options may
be reused across requests, and a PHP worker that remains running may retain a
client that was created with an older URI.

Because of this persistence behavior:

- After changing `MONGO_URI`, old worker processes may continue using the previous
  connection URI until they are recycled.
- You must reload PHP-FPM or recycle Apache workers (according to your actual
  runtime) to ensure new workers pick up the new `MONGO_URI`.
- Do not assume that a connection is closed at the end of every PHP request.
- Before applying persistence-related details to a production system, verify the
  `ext-mongodb` extension version installed on the production server.

### Credential Rotation Procedure

The following procedure is for planning purposes only. Do not perform any of these
steps against a production system without explicit authorization.

1. Create a new MongoDB Atlas Database User with the minimum required privileges.
2. Construct a new `MONGO_URI` using the new credentials. Do not display the URI
   value in terminal output or reports.
3. Record the new value in the production environment configuration.
4. Verify configuration syntax before reloading.
5. Reload PHP-FPM or recycle Apache workers according to your actual deployment,
   so that new workers receive the new environment.
6. Verify website operation and MongoDB connectivity.
7. Verify that old workers and old clients are terminated according to your runtime.
8. Keep the old Database User in place until success is confirmed.
9. Delete the old Database User only after receiving explicit authorization.

Do not guarantee zero downtime without evidence from the actual deployment.

### Rollback Procedure

The rollback procedure accounts for persistent client behavior:

- Keep the old Database User in Atlas.
- Restore the previous `MONGO_URI` value in the environment configuration.
- Reload PHP-FPM or recycle Apache workers according to your actual runtime.
- Test the new connection.
- Do not delete the old Database User until the rollback is confirmed successful.

## 16. Security Notes

- `.env` contains secrets and is gitignored — never commit it.
- `DB_PASSWORD` is supplied via environment variable, never hardcoded.
- The `db` container publishes no host port.
- Backend binds to `0.0.0.0` inside the container but host publishing is
  restricted to `127.0.0.1:3000`.
- Storage is mounted read-only into the backend container.
- The Backend uses fail-closed database target validation: it refuses to start
  unless the effective configuration matches the selected `DB_TARGET_MODE`
  (`local` or `docker`).
- The `/secrets/`, `/credential/`, `/storage/`, `/snapshot/`, and `/export/`
  directories are gitignored per Task 78/80.

## 17. Component Separation

| Concern | Handling |
|---------|----------|
| Backend vs. db | Different lifecycles; backend connects via `db:5432` on internal network |
| Frontend vs. backend | Different stacks; frontend proxies `/api` to `backend:3000` server-side |
| Storage vs. backend | Document binaries survive container rebuilds via read-only bind mount |
| Ministry website vs. Vayupak app | Separate hosting lifecycle; Ministry site remains outside Compose |

## 18. Troubleshooting

This section covers common problems when deploying with Docker Compose and how
to fix them. The `docker compose` commands below work the same on Windows
(PowerShell or Command Prompt) and Linux/macOS. Where a Windows-native command
differs, the PowerShell form is shown.

### Docker Engine not running

**Symptom:** `docker compose` commands fail with "Cannot connect to the Docker
daemon", "Is the docker daemon running?", or similar.

**Fix:**
- Windows/macOS: Start Docker Desktop and wait until the engine status shows
  "Engine running" (check the Docker menu-bar/taskbar icon).
- Linux: start and enable the Docker service:
  ```sh
  sudo systemctl start docker
  sudo systemctl enable docker
  ```
- Verify the daemon responds:
  ```sh
  docker info
  ```

### Missing or invalid .env

**Symptom:** `docker compose up -d` fails, or containers start but the backend
cannot run because environment variables are empty or `.env` does not exist.

**Fix:**
1. Create `.env` from the example (run in the monorepo root):
   ```sh
   copy .env.example .env     # Windows (cmd / PowerShell)
   cp .env.example .env       # Linux/macOS
   ```
2. Edit `.env` and replace every placeholder value (`change-me`,
   `REQUIRED-replace-with-your-...`) with a real value.
3. Never commit `.env` — it is gitignored (see Section 16).
4. Recreate the containers so they pick up the new values:
   ```sh
   docker compose up -d
   ```

### Required environment variables missing (DB_PASSWORD, STORAGE_HOST_PATH)

**Symptom:** Backend crashes or refuses to start; database or storage errors
appear in `docker compose logs backend`.

**Fix:** Confirm `.env` defines non-empty values for:
- `DB_PASSWORD` — password for the `vayupak_app` database user; must match the
  `POSTGRES_PASSWORD` used by the `db` service.
- `STORAGE_HOST_PATH` — absolute host path to the Canonical Storage directory.

Then restart:
```sh
docker compose up -d
```

### Storage path incorrect (STORAGE_HOST_PATH must point to the main/files directory)

**Symptom:** Document download returns 404 even though a database record exists,
or the backend container fails to start with a bind-mount error.

**Fix:**
1. `STORAGE_HOST_PATH` must point at the `main/files` directory itself — the
   directory that contains the document files directly — not its parent.
2. Verify the directory exists on the host:
   - Windows (PowerShell): `Test-Path $env:STORAGE_HOST_PATH`
   - Linux/macOS: `ls "$STORAGE_HOST_PATH"`
3. Verify the files are mounted inside the backend container:
   ```sh
   docker compose exec backend ls /app/storage
   ```
4. Correct `.env` if needed and restart:
   ```sh
   docker compose up -d
   ```

Inside the container the backend resolves paths as
`path.resolve(STORAGE_ROOT, filename)` with `STORAGE_ROOT=/app/storage`, while
`file_path` in the database is stored as `main/files/{filename}`.

### Snapshot path incorrect (SNAPSHOT_HOST_PATH)

**Symptom:** The separate snapshot import step fails to find the JSONL files
(`tb_files_department.jsonl`, `tb_files_category.jsonl`,
`tb_files_snapshot_*.jsonl`).

**Fix:**
1. `SNAPSHOT_HOST_PATH` must point to the directory containing the JSONL
   snapshot files on the host.
2. Verify the directory exists on the host:
   - Windows (PowerShell): `Test-Path $env:SNAPSHOT_HOST_PATH`
   - Linux/macOS: `ls "$SNAPSHOT_HOST_PATH"`
3. Correct `.env` if needed and re-run the import:
   ```sh
   docker compose -f docker-compose.yml -f docker-compose.import.yml run --rm backend node import-snapshot.js
   ```

### Port 8080 or 3000 already in use

**Symptom:** `docker compose up -d` fails with "port is already allocated" for
`127.0.0.1:8080` (frontend) or `127.0.0.1:3000` (backend), or a service
healthcheck never becomes healthy.

**Fix:**
1. Find the process using the port:
   - Windows (PowerShell): `netstat -ano | findstr :8080` then
     `Get-Process -Id <PID>` to identify it; repeat for port 3000.
   - Linux/macOS: `sudo lsof -i :8080` or `ss -ltnp | grep :8080`; repeat for
     port 3000.
2. Stop the conflicting program, or change the published ports in
   `docker-compose.yml` (for example `127.0.0.1:8081:80` for the frontend and
   `127.0.0.1:3001:3000` for the backend).
3. Apply the change:
   ```sh
   docker compose up -d
   ```

### Database healthcheck failure

**Symptom:** `docker compose ps` shows `db` as unhealthy or restarting, and the
backend cannot start because it waits for the db healthcheck.

**Fix:**
1. Inspect the database container logs:
   ```sh
   docker compose logs db
   ```
2. Check that PostgreSQL is accepting connections inside the container:
   ```sh
   docker compose exec db pg_isready -U vayupak_app
   ```
3. Common causes: `DB_PASSWORD`/`POSTGRES_PASSWORD` mismatch in `.env`, the
   `vayupak_db_data` volume is locked by another PostgreSQL instance, or the
   host is out of disk space.
4. Restart the database service:
   ```sh
   docker compose restart db
   ```

### Backend migration failure

**Symptom:** The backend container exits or stays unhealthy; `docker compose
logs backend` shows schema/migration errors.

**Fix:**
1. Inspect the backend logs:
   ```sh
   docker compose logs backend
   ```
2. The migration runs automatically on Backend startup from
   `database/migrations/001_initial_schema.sql`; a failure prevents Backend
   startup.
3. Common causes: the `db` service is not yet healthy (wait for
   `docker compose ps` to show `db` healthy), or the `DB_*` variables in `.env`
   do not match the `db` service environment.
4. After fixing `.env`, rebuild and restart the backend:
   ```sh
   docker compose up -d --build backend
   ```

### Document download returns 404

**Symptom:** A document download request returns HTTP 404 although a database
record for the document exists.

**Fix:**
1. Confirm the storage path (see "Storage path incorrect" above): the file must
   exist in the `main/files` directory configured by `STORAGE_HOST_PATH`.
2. Verify the file is mounted inside the backend container:
   ```sh
   docker compose exec backend ls /app/storage
   ```
3. The backend resolves document paths as `path.resolve(STORAGE_ROOT,
   filename)` (`STORAGE_ROOT=/app/storage`); `file_path` in the database is
   stored as `main/files/{filename}`.
4. Check backend logs for storage errors:
   ```sh
   docker compose logs backend
   ```
5. If the record exists but the file is missing from Canonical Storage, restore
   the file from backup or re-import the snapshot (Section 10).

### Safe restart and stop commands

**Safe restart** (preserves the `vayupak_db_data` volume and all database
data):
```sh
docker compose down
docker compose up -d
```

**Safe stop** (containers are stopped and removed, but the `vayupak_db_data`
volume and its PostgreSQL data are preserved):
```sh
docker compose down
```
The same `docker compose down` / `docker compose up -d` commands work in
Windows PowerShell, Command Prompt, and Linux/macOS terminals.

**⚠️ Do not** run `docker compose down -v` unless you intend to delete the
database volume permanently: it removes `vayupak_db_data` and all PostgreSQL
data inside it, including data imported via Snapshot Import. Back up first
(Section 13) and verify the backup is restorable before deleting any volume.

## Distinction of Operations

- **First-time database initialization**: Compose creates `vayupak_db`/`vayupak_app` automatically.
- **Schema migration**: Runs on Backend startup; idempotent (`IF NOT EXISTS`).
- **Snapshot import**: Separate step via `import-snapshot.js`; not part of startup.
- **Storage readiness**: External directory mounted read-only; verified at startup.
- **Normal application startup**: `docker compose up -d` after all prerequisites.

No step in this document has been executed or verified during this task. All
instructions are for future deployment operations.
