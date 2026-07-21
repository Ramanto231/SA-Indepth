<?php

declare(strict_types=1);

define('SITE_NAME', 'SA-InDepth');
define('BASE_CITY', 'San Antonio');
define('BASE_STATE', 'TX');
define('BASE_COUNTRY', 'US');

define('TICKETMASTER_API_KEY', getenv('TICKETMASTER_API_KEY') ?: '');
define('OPENWEATHER_API_KEY', getenv('OPENWEATHER_API_KEY') ?: '');

define('TICKETMASTER_EVENTS_URL', 'https://app.ticketmaster.com/discovery/v2/events.json');
define('OPENWEATHER_CURRENT_URL', 'https://api.openweathermap.org/data/2.5/weather');
define('OPENWEATHER_FORECAST_URL', 'https://api.openweathermap.org/data/2.5/forecast');
define('EVENTS_CACHE_TTL', 900);

define('WEATHER_UNITS', 'imperial');

// This points to the root folder your team will eventually provide.
define('WEATHER_IMAGE_DIR', 'Weather');