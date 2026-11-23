const path = require("path");

// Load .env from the project root explicitly so configuration is predictable
// regardless of the process working directory.
require("dotenv").config({ path: path.resolve(__dirname, "../../.env"), override: true });

const { Pool } = require("pg");

// Database target validation modes.
// Local development mode: strict expected target of 127.0.0.1:5433 / vayupak_db / vayupak_app.
// Docker mode: Compose database target of db:5432 / vayupak_db / vayupak_app.
// Unknown modes are rejected. No general-purpose validation bypass is provided.
const DB_TARGET_MODE = (process.env.DB_TARGET_MODE || "local").toLowerCase();

const TARGETS = {
    local: {
        host: "127.0.0.1",
        port: 5433,
        database: "vayupak_db",
        user: "vayupak_app",
    },
    docker: {
        host: "db",
        port: 5432,
        database: "vayupak_db",
        user: "vayupak_app",
    },
};

if (!TARGETS[DB_TARGET_MODE]) {
    console.error(`FATAL: Unknown DB_TARGET_MODE "${process.env.DB_TARGET_MODE}". Expected "local" or "docker".`);
    process.exit(1);
}

const DEV_TARGET = TARGETS[DB_TARGET_MODE];

const pool = new Pool({
    host: process.env.DB_HOST || DEV_TARGET.host,
    port: Number(process.env.DB_PORT || DEV_TARGET.port),
    database: process.env.DB_NAME || DEV_TARGET.database,
    user: process.env.DB_USER || DEV_TARGET.user,
    password: process.env.DB_PASSWORD,
    max: 10,
    connectionTimeoutMillis: 5000,
});

// Fail-closed configuration validation.
// Refuse to start if the effective config does not match the selected target.
// Never silently fall back to another port or database.
// Passwords and connection strings are never logged.
const effectiveConfig = {
    host: pool.options.host,
    port: pool.options.port,
    database: pool.options.database,
    user: pool.options.user,
};

const mismatches = [];
if (String(effectiveConfig.host) !== DEV_TARGET.host) {
    mismatches.push(`host: ${effectiveConfig.host} (expected ${DEV_TARGET.host})`);
}
if (Number(effectiveConfig.port) !== DEV_TARGET.port) {
    mismatches.push(`port: ${effectiveConfig.port} (expected ${DEV_TARGET.port})`);
}
if (String(effectiveConfig.database) !== DEV_TARGET.database) {
    mismatches.push(`database: ${effectiveConfig.database} (expected ${DEV_TARGET.database})`);
}
if (String(effectiveConfig.user) !== DEV_TARGET.user) {
    mismatches.push(`user: ${effectiveConfig.user} (expected ${DEV_TARGET.user})`);
}

if (mismatches.length > 0) {
    console.error(`FATAL: Database configuration does not match ${DB_TARGET_MODE} target:`);
    mismatches.forEach((m) => console.error(`  - ${m}`));
    console.error("Refusing to start to prevent accidental connection to wrong database.");
    process.exit(1);
}

// Test the connection on startup
pool.on("error", (err) => {
    console.error("Unexpected error on idle PostgreSQL client:", err.message);
});

module.exports = pool;