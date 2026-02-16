CREATE TABLE IF NOT EXISTS farmers (
    id INTEGER PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    crop_type VARCHAR(100) NOT NULL,
    location VARCHAR(255) DEFAULT 'Kyera Farm, Mbarara'
);

CREATE TABLE IF NOT EXISTS weather_cache (
    id INTEGER PRIMARY KEY,
    city VARCHAR(100) NOT NULL,
    temp DECIMAL(5,2),
    humidity INT,
    rainfall DECIMAL(5,2),
    forecast_json TEXT,
    cached_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS advisory_log (
    id INTEGER PRIMARY KEY,
    farmer_id INT,
    alert_type VARCHAR(255),
    message TEXT,
    severity VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pending_sms (
    id INTEGER PRIMARY KEY,
    phone VARCHAR(20) NOT NULL,
    message VARCHAR(255) NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
