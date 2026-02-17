# Smart Agricultural Advisory Application

This application provides real-time, rule-based agricultural advice for Kyera Agricultural Farm, Mbarara.

## Core Features
- **Weather Dashboard**: Real-time display of temperature, humidity, and rainfall.
- **Rule-Based Engine**: Automatic detection of risks like Banana Xanthomonas Wilt (BXW).
- **SMS Queue**: Simulation of an SMS gateway for farmer alerts.
- **Responsive Design**: Mobile-first dashboard for use on smartphones.

---

## Instructions for DDEV Users

If you are using **DDEV**, follow these steps to get the application running:

1.  **Initialize DDEV**:
    If you haven't already initialized the project, run:
    ```bash
    ddev config --project-type=php --php-version=8.2 --docroot=.
    ddev start
    ```

2.  **Install Dependencies**:
    The project uses core PHP and Bootstrap (via CDN), so no extra `composer install` is required unless you add more packages.

3.  **Initialize the Database**:
    The application will automatically detect DDEV and use the built-in MySQL database. To create the tables and seed initial farmer data, run:
    ```bash
    ddev ssh
    php init_db.php
    exit
    ```

4.  **Access the Dashboard**:
    Open the application in your browser:
    ```bash
    ddev launch
    ```

---

## Manual Setup (Non-DDEV)

1.  **Database Configuration**:
    - By default, the app uses **SQLite** for easy testing.
    - If you wish to use a local MySQL server, edit `includes/db.php` and set `DB_TYPE` to `mysql`.

2.  **Initialize Database**:
    ```bash
    php init_db.php
    ```

3.  **Run with PHP Built-in Server**:
    ```bash
    php -S localhost:8000
    ```
    Then visit `http://localhost:8000` in your browser.

---

## Project Structure
- `api.php`: Main backend controller.
- `index.php`: Mobile-first dashboard.
- `includes/Engine.php`: Rule-based logic engine.
- `includes/WeatherAPI.php`: Weather fetching and 6-hour caching.
- `includes/SMSHandler.php`: SMS simulation logic.
- `schema.sql`: Database table definitions.
