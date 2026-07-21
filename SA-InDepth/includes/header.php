<?php if (!isset($pageTitle)) { $pageTitle = SITE_NAME; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle . ' | ' . SITE_NAME); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container site-header-inner">
            <a class="site-brand" href="index.php"><?php echo e(SITE_NAME); ?></a>

            <nav class="site-nav" aria-label="Main navigation">
                <a class="<?php echo nav_is_active('index.php') ? 'active' : ''; ?>" href="index.php">Home</a>
                <a class="<?php echo nav_is_active('restaurants.php') ? 'active' : ''; ?>" href="restaurants.php">Restaurants</a>
                <a class="<?php echo nav_is_active('events.php') ? 'active' : ''; ?>" href="events.php">Events</a>
                <a class="<?php echo nav_is_active('weather.php') ? 'active' : ''; ?>" href="weather.php">Weather</a>
                <a class="<?php echo nav_is_active('nightlife.php') ? 'active' : ''; ?>" href="nightlife.php">Nightlife</a>
            </nav>
        </div>
    </header>

    <main>