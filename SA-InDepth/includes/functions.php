<?php

declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function current_page_name(): string
{
    return basename($_SERVER['SCRIPT_NAME'] ?? '');
}

function nav_is_active(string $fileName): bool
{
    return current_page_name() === $fileName;
}

function asset_or_placeholder(string $relativePath, string $label = 'Image'): string
{
    $fullPath = __DIR__ . '/../' . ltrim($relativePath, '/');

    if ($relativePath !== '' && is_file($fullPath)) {
        return $relativePath;
    }

    $safeLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');

    return "data:image/svg+xml;utf8," .
        "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 900 560'>" .
        "<rect width='900' height='560' fill='%23efe4d5'/>" .
        "<rect x='36' y='36' width='828' height='488' rx='28' fill='%23ddc6af'/>" .
        "<text x='50%' y='50%' dominant-baseline='middle' text-anchor='middle' " .
        "font-family='Arial, sans-serif' font-size='34' fill='%23634d43'>{$safeLabel}</text>" .
        "</svg>";
}

function fetch_json(string $url): array
{
    if (!function_exists('curl_init')) {
        return [
            'ok' => false,
            'data' => [],
            'error' => 'cURL is not enabled in this PHP environment.',
            'status_code' => null
        ];
    }

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_USERAGENT => 'SA-InDepth/1.0',
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2
    ]);

    $response = curl_exec($ch);
    $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);

    if ($response === false) {
        return [
            'ok' => false,
            'data' => [],
            'error' => 'cURL request failed: ' . ($curlError ?: 'Unknown cURL error'),
            'status_code' => $statusCode ?: null
        ];
    }

    $decoded = json_decode($response, true);

    if (!is_array($decoded)) {
        return [
            'ok' => false,
            'data' => [],
            'error' => 'Invalid JSON response. HTTP status: ' . ($statusCode ?: 'unknown'),
            'status_code' => $statusCode ?: null
        ];
    }

    return [
        'ok' => true,
        'data' => $decoded,
        'error' => null,
        'status_code' => $statusCode ?: null
    ];
}

function read_cache_file(string $filePath, int $ttl): ?array
{
    if (!is_file($filePath)) {
        return null;
    }

    $lastModified = filemtime($filePath);

    if ($lastModified === false) {
        return null;
    }

    if ((time() - $lastModified) > $ttl) {
        return null;
    }

    $contents = file_get_contents($filePath);

    if ($contents === false || $contents === '') {
        return null;
    }

    $decoded = json_decode($contents, true);

    return is_array($decoded) ? $decoded : null;
}

function write_cache_file(string $filePath, array $data): void
{
    $directory = dirname($filePath);

    if (!is_dir($directory)) {
        mkdir($directory, 0777, true);
    }

    file_put_contents($filePath, json_encode($data, JSON_PRETTY_PRINT));
}

function get_ticketmaster_events(int $size = 8): array
{
    if (!defined('TICKETMASTER_API_KEY') || trim(TICKETMASTER_API_KEY) === '') {
        return [
            'events' => [],
            'error' => 'Ticketmaster API key has not been added yet.'
        ];
    }

    $cacheFile = __DIR__ . '/../cache/ticketmaster_events.json';
    $cachedData = read_cache_file($cacheFile, EVENTS_CACHE_TTL);

    if ($cachedData !== null) {
        $events = $cachedData['_embedded']['events'] ?? [];

        if (is_array($events) && !empty($events)) {
            return [
                'events' => array_slice($events, 0, $size),
                'error' => null
            ];
        }
    }

    $query = http_build_query([
        'apikey' => TICKETMASTER_API_KEY,
        'city' => BASE_CITY,
        'stateCode' => BASE_STATE,
        'countryCode' => BASE_COUNTRY,
        'size' => $size,
        'sort' => 'date,asc',
        'startDateTime' => gmdate('Y-m-d\TH:i:s\Z')
    ]);

    $url = TICKETMASTER_EVENTS_URL . '?' . $query;
    $result = fetch_json($url);

    if (!$result['ok']) {
        return [
            'events' => [],
            'error' => 'Ticketmaster request failed: ' . ($result['error'] ?? 'Unknown request error')
        ];
    }

    if (!empty($result['data']['fault']['faultstring'])) {
        return [
            'events' => [],
            'error' => 'Ticketmaster service error: ' . $result['data']['fault']['faultstring']
        ];
    }

    if (!empty($result['data']['errors']) && is_array($result['data']['errors'])) {
        $firstError = $result['data']['errors'][0] ?? [];
        $detail = $firstError['detail'] ?? $firstError['message'] ?? 'Unknown API error';

        return [
            'events' => [],
            'error' => 'Ticketmaster API error: ' . $detail
        ];
    }

    $events = $result['data']['_embedded']['events'] ?? [];

    if (!is_array($events) || empty($events)) {
        return [
            'events' => [],
            'error' => 'Ticketmaster request worked, but no events matched the current filters.'
        ];
    }

    write_cache_file($cacheFile, $result['data']);

    return [
        'events' => array_slice($events, 0, $size),
        'error' => null
    ];
}

function event_image(array $event): string
{
    $images = $event['images'] ?? [];

    if (!is_array($images) || empty($images)) {
        return asset_or_placeholder('', 'Event');
    }

    $bestImageUrl = '';
    $bestImageArea = 0;

    foreach ($images as $image) {
        $url = $image['url'] ?? '';
        $width = (int)($image['width'] ?? 0);
        $height = (int)($image['height'] ?? 0);
        $ratio = $image['ratio'] ?? '';

        if ($url === '') {
            continue;
        }

        if ($ratio === '16_9') {
            $area = $width * $height;

            if ($area > $bestImageArea) {
                $bestImageArea = $area;
                $bestImageUrl = $url;
            }
        }
    }

    if ($bestImageUrl !== '') {
        return $bestImageUrl;
    }

    return $images[0]['url'] ?? asset_or_placeholder('', 'Event');
}

function format_event_date(array $event): string
{
    $localDate = $event['dates']['start']['localDate'] ?? '';

    if ($localDate === '') {
        return 'Date unavailable';
    }

    $timestamp = strtotime($localDate);

    if ($timestamp === false) {
        return $localDate;
    }

    return date('F j, Y', $timestamp);
}

function format_event_time(array $event): string
{
    $localTime = $event['dates']['start']['localTime'] ?? '';

    if ($localTime === '') {
        return 'Time unavailable';
    }

    $timestamp = strtotime($localTime);

    if ($timestamp === false) {
        return $localTime;
    }

    return date('g:i A', $timestamp);
}

function event_venue(array $event): string
{
    return $event['_embedded']['venues'][0]['name'] ?? 'Venue unavailable';
}

function event_location(array $event): string
{
    $venue = $event['_embedded']['venues'][0] ?? [];
    $city = $venue['city']['name'] ?? BASE_CITY;
    $state = $venue['state']['stateCode'] ?? BASE_STATE;

    return trim($city . ', ' . $state, ', ');
}

function event_category(array $event): string
{
    $segment = trim((string)($event['classifications'][0]['segment']['name'] ?? ''));
    $type = trim((string)($event['classifications'][0]['type']['name'] ?? ''));
    $subType = trim((string)($event['classifications'][0]['subType']['name'] ?? ''));

    foreach ([$segment, $type, $subType] as $value) {
        if ($value !== '' && strtolower($value) !== 'undefined') {
            return $value;
        }
    }

    return 'Live Event';
}

function event_days_away(array $event): ?int
{
    $localDate = $event['dates']['start']['localDate'] ?? '';

    if ($localDate === '') {
        return null;
    }

    $eventDate = strtotime($localDate);
    $todayDate = strtotime(date('Y-m-d'));

    if ($eventDate === false || $todayDate === false) {
        return null;
    }

    return (int) floor(($eventDate - $todayDate) / 86400);
}

function split_events_by_date(array $events): array
{
    $featuredSoon = [];
    $upcomingLater = [];

    foreach ($events as $event) {
        $daysAway = event_days_away($event);

        if ($daysAway === null || $daysAway < 0) {
            continue;
        }

        if ($daysAway <= 2 && count($featuredSoon) < 2) {
            $featuredSoon[] = $event;
        } else {
            $upcomingLater[] = $event;
        }
    }

    return [
        'featuredSoon' => $featuredSoon,
        'upcomingLater' => $upcomingLater
    ];
}

function weather_condition_to_image(string $main, string $description = ''): string
{
    $main = strtolower(trim($main));
    $description = strtolower(trim($description));

    if (str_contains($main, 'thunderstorm')) {
        return WEATHER_IMAGE_DIR . '/storm.jpg';
    }

    if (str_contains($main, 'rain') || str_contains($description, 'rain')) {
        return WEATHER_IMAGE_DIR . '/rain.jpg';
    }

    if (str_contains($main, 'drizzle')) {
        return WEATHER_IMAGE_DIR . '/rain.jpg';
    }

    if (str_contains($main, 'snow')) {
        return WEATHER_IMAGE_DIR . '/snowy.jpg';
    }

    if (str_contains($main, 'clouds')) {
        if (str_contains($description, 'few') || str_contains($description, 'scattered')) {
            return WEATHER_IMAGE_DIR . '/partly-cloudy.jpg';
        }

        return WEATHER_IMAGE_DIR . '/cloudy.jpg';
    }

    if (str_contains($main, 'clear')) {
        return WEATHER_IMAGE_DIR . '/sunny.jpg';
    }

    return WEATHER_IMAGE_DIR . '/sunny.jpg';
}

function get_weather_data(): array
{
     if (!defined('OPENWEATHER_API_KEY') || trim(OPENWEATHER_API_KEY) === '') {
        return sample_weather_data('OpenWeather API key has not been added yet.');
    }

    $currentQuery = http_build_query([
        'q' => BASE_CITY . ',' . BASE_COUNTRY,
        'appid' => OPENWEATHER_API_KEY,
        'units' => WEATHER_UNITS
    ]);

    $forecastQuery = http_build_query([
        'q' => BASE_CITY . ',' . BASE_COUNTRY,
        'appid' => OPENWEATHER_API_KEY,
        'units' => WEATHER_UNITS
    ]);

    $currentResult = fetch_json(OPENWEATHER_CURRENT_URL . '?' . $currentQuery);
    $forecastResult = fetch_json(OPENWEATHER_FORECAST_URL . '?' . $forecastQuery);

    if (!$currentResult['ok'] || !$forecastResult['ok']) {
        return sample_weather_data('Live weather data is not available yet, so placeholder values are being used.');
    }

    $current = $currentResult['data'];
    $forecastList = $forecastResult['data']['list'] ?? [];

    if (!is_array($forecastList) || empty($forecastList)) {
        return sample_weather_data('Forecast data could not be processed right now.');
    }

    $todayMain = $current['weather'][0]['main'] ?? 'Clear';
    $todayDescription = $current['weather'][0]['description'] ?? 'clear sky';

    $today = [
        'condition' => ucfirst($todayDescription),
        'temp' => round((float)($current['main']['temp'] ?? 0)),
        'high' => round((float)($current['main']['temp_max'] ?? 0)),
        'low' => round((float)($current['main']['temp_min'] ?? 0)),
        'humidity' => (int)($current['main']['humidity'] ?? 0),
        'summary' => ucfirst($todayDescription) . ' conditions are expected across San Antonio today.',
        'image' => asset_or_placeholder(
            weather_condition_to_image($todayMain, $todayDescription),
            ucfirst($todayDescription)
        )
    ];

    $grouped = [];

    foreach ($forecastList as $entry) {
        if (empty($entry['dt_txt'])) {
            continue;
        }

        $dateKey = substr($entry['dt_txt'], 0, 10);
        $grouped[$dateKey][] = $entry;
    }

    ksort($grouped);

    $timezoneOffset = (int)($forecastResult['data']['city']['timezone'] ?? 0);
    $localNow = time() + $timezoneOffset;
    $todayDate = gmdate('Y-m-d', $localNow);

    $nextDays = [];

    foreach ($grouped as $dateKey => $entries) {
        if ($dateKey <= $todayDate) {
            continue;
        }

        $middayEntry = $entries[0];
        $bestDistance = PHP_INT_MAX;
        $high = -INF;
        $low = INF;

        foreach ($entries as $entry) {
            $timePart = substr($entry['dt_txt'], 11, 5);
            $hour = (int)substr($timePart, 0, 2);
            $distance = abs(12 - $hour);

            if ($distance < $bestDistance) {
                $bestDistance = $distance;
                $middayEntry = $entry;
            }

            $entryHigh = (float)($entry['main']['temp_max'] ?? 0);
            $entryLow = (float)($entry['main']['temp_min'] ?? 0);

            if ($entryHigh > $high) {
                $high = $entryHigh;
            }

            if ($entryLow < $low) {
                $low = $entryLow;
            }
        }

        $main = $middayEntry['weather'][0]['main'] ?? 'Clear';
        $description = $middayEntry['weather'][0]['description'] ?? 'clear sky';

        $nextDays[] = [
            'day_label' => date('l', strtotime($dateKey)),
            'condition' => ucfirst($description),
            'high' => round($high),
            'low' => round($low),
            'humidity' => (int)($middayEntry['main']['humidity'] ?? 0),
            'wind' => round((float)($middayEntry['wind']['speed'] ?? 0)),
            'image' => asset_or_placeholder(
                weather_condition_to_image($main, $description),
                ucfirst($description)
            )
        ];

        if (count($nextDays) >= 5) {
            break;
        }
    }

    return [
        'today' => $today,
        'forecast' => $nextDays,
        'error' => null
    ];
}

function sample_weather_data(?string $error = null): array
{
    return [
        'today' => [
            'condition' => 'Sunny and warm',
            'temp' => 89,
            'high' => 93,
            'low' => 72,
            'humidity' => 36,
            'summary' => 'Sunny and warm conditions are expected across San Antonio today.',
            'image' => asset_or_placeholder(WEATHER_IMAGE_DIR . '/sunny.jpg', 'Sunny Weather')
        ],
        'forecast' => [
            [
                'day_label' => 'Sunday',
                'condition' => 'Partly cloudy',
                'high' => 86,
                'low' => 70,
                'humidity' => 40,
                'wind' => 9,
                'image' => asset_or_placeholder(WEATHER_IMAGE_DIR . '/partly-cloudy.jpg', 'Partly Cloudy')
            ],
            [
                'day_label' => 'Monday',
                'condition' => 'Cloudy',
                'high' => 81,
                'low' => 68,
                'humidity' => 49,
                'wind' => 11,
                'image' => asset_or_placeholder(WEATHER_IMAGE_DIR . '/cloudy.jpg', 'Cloudy')
            ],
            [
                'day_label' => 'Tuesday',
                'condition' => 'Light rain',
                'high' => 77,
                'low' => 66,
                'humidity' => 62,
                'wind' => 8,
                'image' => asset_or_placeholder(WEATHER_IMAGE_DIR . '/rain.jpg', 'Rain')
            ],
            [
                'day_label' => 'Wednesday',
                'condition' => 'Partly cloudy',
                'high' => 83,
                'low' => 69,
                'humidity' => 42,
                'wind' => 10,
                'image' => asset_or_placeholder(WEATHER_IMAGE_DIR . '/partly-cloudy.jpg', 'Partly Cloudy')
            ],
            [
                'day_label' => 'Thursday',
                'condition' => 'Sunny',
                'high' => 90,
                'low' => 73,
                'humidity' => 35,
                'wind' => 7,
                'image' => asset_or_placeholder(WEATHER_IMAGE_DIR . '/sunny.jpg', 'Sunny')
            ]
        ],
        'error' => $error
    ];
}