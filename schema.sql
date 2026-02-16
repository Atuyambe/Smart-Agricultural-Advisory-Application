-- Use standard SQL where possible.
-- Note: SQLite uses AUTOINCREMENT, MySQL uses AUTO_INCREMENT.
-- This schema is optimized for the current environment but easily portable.

CREATE TABLE IF NOT EXISTS farmers (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    phone TEXT NOT NULL,
    crop_type TEXT NOT NULL,
    location TEXT DEFAULT 'Kyera Farm, Mbarara'
);

CREATE TABLE IF NOT EXISTS weather_cache (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    city TEXT NOT NULL,
    temp REAL,
    humidity INTEGER,
    rainfall REAL,
    forecast_json TEXT,
    cached_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS advisory_log (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    farmer_id INTEGER,
    alert_type TEXT,
    message TEXT,
    severity TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pending_sms (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    phone TEXT NOT NULL,
    message TEXT NOT NULL,
    status TEXT DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
