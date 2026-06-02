<?php

namespace App\Models;

use App\Services\WeatherService;

class WeatherCache extends BaseModel
{
    protected $table = 'weather_cache';

    public function getByUnitWithForecast($unitId)
    {
        $unitModel = new AdministrativeUnit();
        $unit = $unitModel->findById($unitId);

        if (!$unit || empty($unit['vi_do']) || empty($unit['kinh_do'])) {
            return null;
        }

        $cacheMinutes = (int)(new SystemSettings())->getSetting('weather_cache_minutes', 180);
        $cached = $this->findOneBy('id_don_vi', $unitId);

        if ($cached && !$this->isExpired($cached['fetched_at'], $cacheMinutes)) {
            return [
                'current' => json_decode($cached['du_lieu_hien_tai'], true),
                'forecast' => json_decode($cached['du_bao_7_ngay'], true),
                'alerts' => json_decode($cached['canh_bao_tu_dong'], true),
                'source' => $cached['nguon_du_lieu'],
                'fetched_at' => $cached['fetched_at'],
            ];
        }

        $weatherService = new WeatherService();
        $live = $weatherService->fetchForecast($unit['vi_do'], $unit['kinh_do']);

        if (!$live) {
            if ($cached) {
                return [
                    'current' => json_decode($cached['du_lieu_hien_tai'], true),
                    'forecast' => json_decode($cached['du_bao_7_ngay'], true),
                    'alerts' => json_decode($cached['canh_bao_tu_dong'], true),
                    'source' => 'cache_fallback',
                    'fetched_at' => $cached['fetched_at'],
                ];
            }
            return null;
        }

        $record = [
            'id_don_vi' => $unitId,
            'du_lieu_hien_tai' => json_encode($live['current'], JSON_UNESCAPED_UNICODE),
            'du_bao_7_ngay' => json_encode($live['forecast'], JSON_UNESCAPED_UNICODE),
            'canh_bao_tu_dong' => json_encode($live['alerts'], JSON_UNESCAPED_UNICODE),
            'nguon_du_lieu' => 'open-meteo',
            'fetched_at' => date('Y-m-d H:i:s'),
        ];

        if ($cached) {
            $this->update($cached['id'], $record);
        } else {
            $this->create($record);
        }

        return [
            'current' => $live['current'],
            'forecast' => $live['forecast'],
            'alerts' => $live['alerts'],
            'source' => 'open-meteo',
            'fetched_at' => $record['fetched_at'],
        ];
    }

    private function isExpired($fetchedAt, $cacheMinutes)
    {
        if (!$fetchedAt) {
            return true;
        }

        $fetchedTs = strtotime($fetchedAt);
        return (time() - $fetchedTs) > ($cacheMinutes * 60);
    }
}
