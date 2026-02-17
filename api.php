<?php
/**
 * api.php - Backend Controller for AJAX requests
 */
header('Content-Type: application/json');

require_once 'includes/db.php';
require_once 'includes/WeatherAPI.php';
require_once 'includes/Engine.php';
require_once 'includes/SMSHandler.php';

try {
    $weatherApi = new WeatherAPI($pdo);
    $smsHandler = new SMSHandler($pdo);

    // Fetch weather data (Mocking enabled for this environment)
    $weatherData = $weatherApi->getWeatherData(false);

    if (!$weatherData || !isset($weatherData['list'])) {
        throw new Exception("Failed to fetch weather data.");
    }

    $currentRaw = $weatherData['list'][0];
    $current = [
        'temp' => $currentRaw['main']['temp'],
        'humidity' => $currentRaw['main']['humidity'],
        'rainfall' => isset($currentRaw['rain']['3h']) ? $currentRaw['rain']['3h'] : 0
    ];

    // Prepare forecast for the engine (simulating daily intervals from the 3h list)
    $forecast = [];
    // For the BXW rule "FOR 3 days", we take a representative sample from the forecast
    // OpenWeatherMap provides 8 points per day (every 3h).
    // We'll take indices 0, 8, 16 to represent roughly 3 days.
    for ($i = 0; $i < count($weatherData['list']); $i += 8) {
        $forecast[] = [
            'humidity' => $weatherData['list'][$i]['main']['humidity'],
            'rainfall' => isset($weatherData['list'][$i]['rain']['3h']) ? $weatherData['list'][$i]['rain']['3h'] : 0
        ];
    }

    // Run Logic Engine
    $alerts = Engine::checkThresholds($current, $forecast);

    // Process alerts: Log and Queue SMS
    $stmt = $pdo->query("SELECT * FROM farmers");
    $farmers = $stmt->fetchAll();

    foreach ($alerts as $alert) {
        // Skip normal conditions for logging/SMS
        if ($alert['severity'] === 'success') continue;

        foreach ($farmers as $farmer) {
            // Match alert to farmer's crop type
            $cropMatch = ($alert['crop'] === 'General') ||
                         (stripos($farmer['crop_type'], $alert['crop']) !== false) ||
                         ($farmer['crop_type'] === 'All');

            if ($cropMatch) {
                // Log to database
                $smsHandler->logAdvisory($farmer['id'], $alert);

                // Queue SMS for high severity alerts
                if ($alert['severity'] === 'danger' || $alert['severity'] === 'warning') {
                    $smsHandler->queueSMS($farmer['phone'], $alert['type'] . ": " . $alert['advice']);
                }
            }
        }
    }

    // Response for dashboard
    echo json_encode([
        'status' => 'success',
        'location' => isset($weatherData['city']['name']) ? $weatherData['city']['name'] : 'Mbarara',
        'current' => $current,
        'weather_desc' => $currentRaw['weather'][0]['description'],
        'weather_icon' => $currentRaw['weather'][0]['icon'],
        'alerts' => $alerts
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
