require("dotenv").config();

const fs = require("fs");
const path = require("path");
const pool = require("./src/config/database");
const app = require("./src/app");

const PORT = Number(process.env.PORT || 3000);
const HOST = process.env.HOST || "127.0.0.1";

// Apply migration on startup (idempotent: IF NOT EXISTS prevents errors if tables already exist)
// Migration must complete successfully before the server begins listening.
// If migration fails, the process exits with a non-zero status.
async function applyMigration() {
    const sql = fs.readFileSync(
        path.join(__dirname, "database/migrations/001_initial_schema.sql"),
        "utf8"
    );
    await pool.query(sql);
    console.log("Migration applied successfully");
}

applyMigration()
    .then(() => {
        app.listen(PORT, HOST, () => {
            console.log("------------------------------------");
            console.log("Vayupak Backend Started");
            console.log(`URL: http://${HOST}:${PORT}`);
            console.log("------------------------------------");
        });
    })
    .catch((err) => {
        console.error("Startup error:", err.message);
        process.exit(1);
    });