<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Weather';
$weatherData = get_weather_data();
$today = $weatherData['today'];
$forecast = $weatherData['forecast'];
$weatherError = $weatherData['error'];

require_once __DIR__ . '/includes/header.php';
?>

<section class="weather-hero" style="background-image: linear-gradient(rgba(74, 52, 46, 0.28), rgba(74, 52, 46, 0.28)), url('<?php echo e($today['image']); ?>');">
    <div class="container weather-hero-inner">
        <p class="eyebrow">Weather Center</p>
        <h1>Today's Forecast in San Antonio</h1>
        <p class="weather-hero-summary">
            <?php echo e($today['summary']); ?>
        </p>

        <div class="weather-stat-row">
            <div class="weather-stat">
                <span class="weather-stat-label">Condition</span>
                <span class="weather-stat-value"><?php echo e($today['condition']); ?></span>
            </div>

            <div class="weather-stat">
                <span class="weather-stat-label">Temperature</span>
                <span class="weather-stat-value"><?php echo e($today['temp']); ?>°F</span>
            </div>

            <div class="weather-stat">
                <span class="weather-stat-label">High / Low</span>
                <span class="weather-stat-value"><?php echo e($today['high']); ?>° / <?php echo e($today['low']); ?>°</span>
            </div>

            <div class="weather-stat">
                <span class="weather-stat-label">Humidity</span>
                <span class="weather-stat-value"><?php echo e($today['humidity']); ?>%</span>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading">
            <p class="eyebrow">Weekly Outlook</p>
            <h2>Rest of the Week</h2>
            <p class="section-copy">
                Today gets the larger banner treatment, while the remaining forecast stays organized in cards.
            </p>
        </div>

        <?php if ($weatherError): ?>
            <div class="message message-warning">
                <p><strong>Weather note:</strong> <?php echo e($weatherError); ?></p>
                <p>The page is still ready to go. It is using placeholder weather values until the live key works.</p>
            </div>
        <?php endif; ?>

        <div class="card-grid weather-card-grid">
            <?php foreach ($forecast as $day): ?>
                <article class="card weather-card">
                    <div class="weather-card-header">
                        <h3><?php echo e($day['day_label']); ?></h3>
                    </div>

                    <div class="card-image-wrap">
                        <img class="card-image" src="<?php echo e($day['image']); ?>" alt="<?php echo e($day['condition']); ?>">
                    </div>

                    <div class="card-body">
                        <p class="card-meta"><strong>Condition:</strong> <?php echo e($day['condition']); ?></p>
                        <p class="card-meta"><strong>High / Low:</strong> <?php echo e($day['high']); ?>° / <?php echo e($day['low']); ?>°</p>
                        <p class="card-meta"><strong>Humidity:</strong> <?php echo e($day['humidity']); ?>%</p>
                        <p class="card-meta"><strong>Wind:</strong> <?php echo e($day['wind']); ?> mph</p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>