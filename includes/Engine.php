<?php
/**
 * Engine.php - Rule-Based Logic Engine for Kyera Agricultural Farm
 */

class Engine {
    /**
     * Checks weather thresholds based on agrometeorological principles.
     *
     * @param array $currentWeather ['temp' => float, 'humidity' => int, 'rainfall' => float]
     * @param array $forecastData Array of days, each ['humidity' => int, 'rainfall' => float]
     * @return array List of alerts
     */
    public static function checkThresholds($currentWeather, $forecastData = []) {
        $alerts = [];

        // 1. Banana Xanthomonas Wilt (BXW) Risk
        // Rule: IF humidity > 75% AND rainfall > 10mm FOR 3 days
        $bxwTriggerDays = 0;
        foreach ($forecastData as $day) {
            if (isset($day['humidity'], $day['rainfall']) && $day['humidity'] > 75 && $day['rainfall'] > 10) {
                $bxwTriggerDays++;
            }
        }

        if ($bxwTriggerDays >= 3) {
            $alerts[] = [
                'type' => 'Banana Xanthomonas Wilt (BXW) Risk',
                'severity' => 'danger',
                'crop' => 'Bananas',
                'message' => 'Critical risk of BXW detected due to sustained high moisture conditions.',
                'advice' => 'Prune infected banana buds immediately with sterilized tools. Uproot and bury infected plants.'
            ];
        }

        // 2. Maize Heat & Drought Stress
        if ($currentWeather['temp'] > 30 && $currentWeather['rainfall'] < 1) {
            $alerts[] = [
                'type' => 'Maize Drought Stress',
                'severity' => 'warning',
                'crop' => 'Maize',
                'message' => 'High temperature and lack of rain may cause wilting in maize.',
                'advice' => 'Apply organic mulch around the base of the plants to conserve soil moisture.'
            ];
        }

        // 3. Bean Rust / Fungal Risk
        if ($currentWeather['humidity'] > 80 && $currentWeather['temp'] < 25) {
            $alerts[] = [
                'type' => 'Bean Fungal Risk',
                'severity' => 'warning',
                'crop' => 'Beans',
                'message' => 'Cool and damp conditions are ideal for Bean Rust development.',
                'advice' => 'Avoid working in the bean fields while plants are wet to prevent spreading spores.'
            ];
        }

        // 4. General Good Conditions
        if (empty($alerts)) {
            $alerts[] = [
                'type' => 'Normal Conditions',
                'severity' => 'success',
                'crop' => 'General',
                'message' => 'Weather conditions are within normal ranges for your crops.',
                'advice' => 'Continue with regular farm maintenance and weeding.'
            ];
        }

        return $alerts;
    }
}
