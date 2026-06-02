<?php
/**
 * File cấu hình hệ thống
 */

return [
    // Cấu hình Database
    'DB_HOST' => 'localhost',
    'DB_NAME' => 'thoi_vu_db',
    'DB_USER' => 'root',
    'DB_PASS' => '',
    
    // Cấu hình App
    'APP_ENV' => 'development',
    'APP_DEBUG' => true,
    
    // Cấu hình Upload
    'UPLOAD_MAX_SIZE' => 5 * 1024 * 1024, // 5MB
    'ALLOWED_IMAGE_TYPES' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],

    // Cấu hình mật khẩu cán bộ
    'PASSWORD_MIN_LENGTH' => 6,

    // Cấu hình thời tiết (Open-Meteo không cần API key)
    'WEATHER_SOURCE' => 'open-meteo',
    'WEATHER_CACHE_MINUTES' => 180,
    'FROST_THRESHOLD' => 2,
    'COLD_THRESHOLD' => 10,
    'HEAVY_RAIN_THRESHOLD' => 50,
];
