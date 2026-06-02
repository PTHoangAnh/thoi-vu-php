<?php

namespace App\Services;

use App\Models\SystemSettings;

class WeatherService
{
    public function fetchForecast($lat, $lon)
    {
        $url = 'https://api.open-meteo.com/v1/forecast?latitude=' . urlencode((string)$lat)
            . '&longitude=' . urlencode((string)$lon)
            . '&current=temperature_2m,relative_humidity_2m,apparent_temperature,weather_code,precipitation,wind_speed_10m,cloud_cover'
            . '&daily=temperature_2m_max,temperature_2m_min,precipitation_sum,weather_code,wind_speed_10m_max,precipitation_probability_max'
            . '&forecast_days=7&timezone=Asia%2FHo_Chi_Minh';

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 8,
                'header' => "Accept: application/json\r\n",
            ],
        ]);

        $response = @file_get_contents($url, false, $context);
        if ($response === false) {
            return null;
        }

        $payload = json_decode($response, true);
        if (!is_array($payload) || empty($payload['current']) || empty($payload['daily'])) {
            return null;
        }

        $current = [
            'temperature' => $payload['current']['temperature_2m'] ?? null,
            'apparent_temperature' => $payload['current']['apparent_temperature'] ?? null,
            'humidity' => $payload['current']['relative_humidity_2m'] ?? null,
            'precipitation' => $payload['current']['precipitation'] ?? null,
            'wind_speed' => $payload['current']['wind_speed_10m'] ?? null,
            'cloud_cover' => $payload['current']['cloud_cover'] ?? null,
            'weather_code' => $payload['current']['weather_code'] ?? null,
            'description' => $this->weatherCodeToText((int)($payload['current']['weather_code'] ?? -1)),
        ];

        $forecast = [];
        $days = $payload['daily']['time'] ?? [];
        foreach ($days as $index => $day) {
            $forecast[] = [
                'date' => $day,
                'temp_max' => $payload['daily']['temperature_2m_max'][$index] ?? null,
                'temp_min' => $payload['daily']['temperature_2m_min'][$index] ?? null,
                'rain' => $payload['daily']['precipitation_sum'][$index] ?? null,
                'rain_probability' => $payload['daily']['precipitation_probability_max'][$index] ?? null,
                'wind_max' => $payload['daily']['wind_speed_10m_max'][$index] ?? null,
                'weather_code' => $payload['daily']['weather_code'][$index] ?? null,
                'description' => $this->weatherCodeToText((int)($payload['daily']['weather_code'][$index] ?? -1)),
            ];
        }

        return [
            'current' => $current,
            'forecast' => $forecast,
            'alerts' => $this->buildWeatherAlerts($current, $forecast),
        ];
    }

    private function buildWeatherAlerts($current, $forecast)
    {
        $thresholds = $this->getAlertThresholds();
        $alerts = [];
        $minTemp = null;
        $maxRain = 0;

        foreach ($forecast as $day) {
            if ($day['temp_min'] !== null) {
                $minTemp = $minTemp === null ? $day['temp_min'] : min($minTemp, $day['temp_min']);
            }
            if ($day['rain'] !== null) {
                $maxRain = max($maxRain, (float)$day['rain']);
            }
        }

        if ($minTemp !== null && $minTemp <= $thresholds['frost']) {
            $alerts[] = 'Cảnh báo sương muối (<= ' . $thresholds['frost'] . ' độ C), chủ động che phủ cây con vào ban đêm.';
        }

        if ($minTemp !== null && $minTemp <= $thresholds['cold']) {
            $alerts[] = 'Cảnh báo rét đậm (<= ' . $thresholds['cold'] . ' độ C), cần bổ sung che phủ gốc và giảm tưới.';
        }

        if ($maxRain >= $thresholds['heavy_rain']) {
            $alerts[] = 'Dự báo mưa lớn (>=' . $thresholds['heavy_rain'] . ' mm/ngày), cần chủ động thoát nước và phòng bệnh nấm.';
        }

        if (empty($alerts) && ($current['temperature'] ?? 0) > 34) {
            $alerts[] = 'Nhiệt độ cao, cần bổ sung tưới sáng/chiều và phủ gốc giữ ẩm.';
        }

        return $alerts;
    }

    private function getAlertThresholds()
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }

        $cached = [
            'frost' => 2.0,
            'cold' => 10.0,
            'heavy_rain' => 50.0,
        ];

        try {
            $settings = new SystemSettings();
            $cached['frost'] = (float)$settings->getSetting('frost_threshold', (string)$cached['frost']);
            $cached['cold'] = (float)$settings->getSetting('cold_threshold', (string)$cached['cold']);
            $cached['heavy_rain'] = (float)$settings->getSetting('heavy_rain_threshold', (string)$cached['heavy_rain']);
        } catch (\Throwable $e) {
            // Keep default thresholds when settings cannot be loaded.
        }

        return $cached;
    }

    private function weatherCodeToText($code)
    {
        $map = [
            0 => 'Trời quang',
            1 => 'Ít mây',
            2 => 'Mây vừa',
            3 => 'Nhiều mây',
            45 => 'Sương mù',
            48 => 'Sương mù dày',
            51 => 'Mưa phùn nhẹ',
            53 => 'Mưa phùn vừa',
            55 => 'Mưa phùn nặng',
            61 => 'Mưa nhẹ',
            63 => 'Mưa vừa',
            65 => 'Mưa to',
            71 => 'Tuyết nhẹ',
            73 => 'Tuyết vừa',
            75 => 'Tuyết dày',
            80 => 'Mưa rào nhẹ',
            81 => 'Mưa rào vừa',
            82 => 'Mưa rào to',
            95 => 'Giông sét',
            96 => 'Giông sét, mưa đá nhẹ',
            99 => 'Giông sét, mưa đá mạnh',
        ];

        return $map[$code] ?? 'Không xác định';
    }
}
