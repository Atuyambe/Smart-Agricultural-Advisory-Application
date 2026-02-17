<?php
/**
 * WeatherAPI.php - Integration with OpenWeatherMap API with Caching
 */

class WeatherAPI {
    private $apiKey = 'YOUR_OPENWEATHERMAP_API_KEY';
    private $lat = -0.6071;
    private $lon = 30.6545;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Fetches weather data either from cache or API.
     */
    public function getWeatherData($useMock = true) {
        if ($useMock) {
            return $this->getMockData();
        }

        // Check cache (6 hours) - Using a portable timestamp
        try {
            $threshold = date('Y-m-d H:i:s', strtotime('-6 hours'));
            $stmt = $this->pdo->prepare("SELECT * FROM weather_cache WHERE city = 'Mbarara' AND cached_at > ? ORDER BY cached_at DESC LIMIT 1");
            $stmt->execute([$threshold]);
            $cached = $stmt->fetch();

            if ($cached) {
                return json_decode($cached['forecast_json'], true);
            }
        } catch (PDOException $e) {
            // Log error or ignore
        }

        // Fetch from API using cURL
        $url = "https://api.openweathermap.org/data/2.5/forecast?lat={$this->lat}&lon={$this->lon}&appid={$this->apiKey}&units=metric";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $output = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            $data = json_decode($output, true);
            $this->cacheData($data);
            return $data;
        }

        // Fallback to mock if API fails (e.g. invalid key)
        return $this->getMockData();
    }

    private function cacheData($data) {
        try {
            $current = $data['list'][0];
            $stmt = $this->pdo->prepare("INSERT INTO weather_cache (city, temp, humidity, rainfall, forecast_json) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                'Mbarara',
                $current['main']['temp'],
                $current['main']['humidity'],
                $current['rain']['3h'] ?? 0,
                json_encode($data)
            ]);
        } catch (PDOException $e) {
            // Ignore cache write errors
        }
    }

    private function getMockData() {
        // Simulating weather that triggers BXW risk for demonstration
        // 40 items to simulate 5 days (8 per day)
        $list = [];
        for ($i = 0; $i < 40; $i++) {
            $dayIndex = floor($i / 8);
            if ($dayIndex < 3) {
                // First 3 days: Humid and Rainy (BXW Risk)
                $list[] = [
                    'dt' => time() + ($i * 3 * 3600),
                    'main' => ['temp' => 22 + rand(-2, 2), 'humidity' => 80 + rand(0, 10)],
                    'rain' => ['3h' => 12 + rand(0, 5)],
                    'weather' => [['description' => 'heavy rain', 'icon' => '10d']]
                ];
            } else {
                // Later: Clearer
                $list[] = [
                    'dt' => time() + ($i * 3 * 3600),
                    'main' => ['temp' => 26 + rand(-2, 2), 'humidity' => 60 + rand(-10, 10)],
                    'rain' => ['3h' => 0],
                    'weather' => [['description' => 'clear sky', 'icon' => '01d']]
                ];
            }
        }
        return [
            'city' => ['name' => 'Mbarara (Simulated)'],
            'list' => $list
        ];
    }
}
