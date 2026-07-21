<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Home';
$heroImage = asset_or_placeholder('assets/images/downtown-san-antonio.jpg', 'Downtown San Antonio');
require_once __DIR__ . '/includes/header.php';

$categories = [
    [
        'title' => 'Restaurants',
        'description' => 'Browse curated local restaurants with visuals, hours, addresses, and featured dishes.',
        'link' => 'restaurants.php'
    ],
    [
        'title' => 'Events',
        'description' => 'See upcoming San Antonio events pulled from our events source.',
        'link' => 'events.php'
    ],
    [
        'title' => 'Weather',
        'description' => 'Check today’s weather banner and the rest of the week at a glance.',
        'link' => 'weather.php'
    ],
    [
        'title' => 'Nightlife',
        'description' => 'Explore a few curated nightlife spots around the city.',
        'link' => 'nightlife.php'
    ]
];
?>

<section class="hero hero-home" style="background-image: linear-gradient(rgba(74, 52, 46, 0.28), rgba(74, 52, 46, 0.28)), url('<?php echo e($heroImage); ?>');">
    <div class="container hero-content">
        <p class="eyebrow">San Antonio City Guide</p>
        <h1>SA-InDepth</h1>
        <p class="hero-text">
            A polished local guide built to help users explore San Antonio through restaurants,
            events, weather, and nightlife in one organized place.
        </p>

        <div class="hero-actions">
            <a class="btn btn-primary" href="restaurants.php">Explore Restaurants</a>
            <a class="btn btn-secondary" href="events.php">View Events</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading">
            <p class="eyebrow">Quick Navigation</p>
            <h2>Browse by Category</h2>
            <p class="section-copy">
                The layout is intentionally simple. Pick a category and jump into a focused page built for that experience.
            </p>
        </div>

        <div class="category-rail" aria-label="Site categories">
            <?php foreach ($categories as $category): ?>
                <a class="category-card" href="<?php echo e($category['link']); ?>">
                    <span class="category-card-title"><?php echo e($category['title']); ?></span>
                    <span class="category-card-copy"><?php echo e($category['description']); ?></span>
                    <span class="category-card-link">Open Page</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container two-column">
        <div>
            <p class="eyebrow">About the City</p>
            <h2>San Antonio at a Glance</h2>
            <p>
                San Antonio stands out for its blend of culture, food, history, and community.
                It is known for landmarks like the River Walk and the Alamo, but it is also shaped
                by its neighborhoods, music, local events, and strong Hispanic heritage.
            </p>
            <p>
                This project keeps that identity in mind with a warm, professional visual style and
                category-driven pages that make the city feel approachable instead of cluttered.
            </p>
        </div>

        <div class="info-panel">
            <h3>What this site focuses on</h3>
            <ul class="feature-list">
                <li>Curated restaurant and nightlife content</li>
                <li>Upcoming event discovery</li>
                <li>Weather-focused daily and weekly views</li>
                <li>Simple page flow and polished card-based UI</li>
            </ul>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>