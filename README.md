# SA-InDepth

SA-InDepth is a PHP-based web application that helps users explore San Antonio through restaurants, local events, weather, and nightlife.

The site combines curated local content with live data from the Ticketmaster Discovery API and OpenWeather API. It uses a responsive card-based interface and does not require a database.

## Features

- Curated San Antonio restaurant listings
- Restaurant images, addresses, hours, and featured dishes
- Upcoming events retrieved from Ticketmaster
- Current weather and a five-day forecast from OpenWeather
- Curated nightlife locations
- Responsive navigation and card-based page layouts
- Local caching of Ticketmaster event data
- Placeholder weather data when the OpenWeather service is unavailable
- JSON endpoints for event and weather data

## Technologies Used

- PHP
- HTML
- CSS
- JavaScript
- cURL
- JSON
- Ticketmaster Discovery API
- OpenWeather API

## Project Structure

```text
SA-InDepth/
├── api/
│   ├── openweather.php
│   └── ticketmaster_events.php
├── assets/
│   ├── css/
│   ├── images/
│   └── js/
├── cache/
├── data/
├── includes/
│   ├── config.php
│   ├── footer.php
│   ├── functions.php
│   └── header.php
├── Rest/
├── Weather/
├── events.php
├── index.php
├── nightlife.php
├── restaurants.php
└── weather.php
```

## Requirements

Before running the project, make sure you have:

- PHP 8.0 or later
- PHP cURL extension enabled
- A modern web browser
- A Ticketmaster API key for live event data
- An OpenWeather API key for live weather data

No database is required.

## API Keys

The application reads both API keys from environment variables:

```text
TICKETMASTER_API_KEY
OPENWEATHER_API_KEY
```

Do not place private API keys directly inside the project files or commit them to GitHub.

### Getting API Keys

Create API keys through:

- Ticketmaster Developer Portal for event data
- OpenWeather for current weather and forecast data

## Running the Project on Windows

Open PowerShell and move into the project directory:

```powershell
cd "C:\path\to\SA-InDepth"
```

Set the API keys for the current PowerShell session:

```powershell
$env:TICKETMASTER_API_KEY="your_ticketmaster_api_key"
$env:OPENWEATHER_API_KEY="your_openweather_api_key"
```

Start PHP's built-in development server:

```powershell
php -S localhost:8000
```

Open the following address in a browser:

```text
http://localhost:8000
```

The environment variables remain active only for the current PowerShell session.

## Running the Project on macOS or Linux

Open a terminal and move into the project directory:

```bash
cd /path/to/SA-InDepth
```

Set the API keys:

```bash
export TICKETMASTER_API_KEY="your_ticketmaster_api_key"
export OPENWEATHER_API_KEY="your_openweather_api_key"
```

Start the development server:

```bash
php -S localhost:8000
```

Open the following address:

```text
http://localhost:8000
```

## Running Without API Keys

The main website, restaurant listings, nightlife page, images, and navigation can still run without API keys.

Without an OpenWeather key, the weather page displays sample weather data.

Without a Ticketmaster key, live event information cannot be retrieved and the events page displays an API-key message.

## JSON Endpoints

The project also provides two local JSON endpoints:

```text
http://localhost:8000/api/ticketmaster_events.php
http://localhost:8000/api/openweather.php
```

These endpoints return the event and weather information used by the application.

## Event Caching

Ticketmaster event responses are cached locally in the `cache` directory for 15 minutes. This reduces unnecessary API requests and improves page-loading performance.

Generated cache files are excluded from Git through `.gitignore`.

## Troubleshooting

### PHP is not recognized

Make sure PHP is installed and its directory is included in your system's `PATH`, or run PHP using the full path to the executable.

### cURL is not enabled

Open the active `php.ini` file and make sure the PHP cURL extension is enabled.

On Windows, the following line should not begin with a semicolon:

```ini
extension=curl
```

Restart the PHP development server after changing `php.ini`.

### SSL certificate error

Make sure PHP is configured with a current CA certificate bundle through the `curl.cainfo` setting in `php.ini`.

### Events do not appear

Confirm that:

- `TICKETMASTER_API_KEY` is set correctly
- The key is active
- PHP cURL is enabled
- The computer has an internet connection
- The Ticketmaster API is responding

### Live weather does not appear

Confirm that:

- `OPENWEATHER_API_KEY` is set correctly
- The key has been activated
- PHP cURL is enabled
- The OpenWeather service is reachable

New OpenWeather API keys may require time to become active.
