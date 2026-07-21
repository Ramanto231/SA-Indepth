<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/data/restaurants.php';

$pageTitle = 'Restaurants';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <p class="eyebrow">Dining Guide</p>
        <h1>Restaurants in San Antonio</h1>
        <p class="page-copy">
            A curated look at local restaurants with a cleaner browsing experience.
            Click a card to expand it and see more details.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="card-grid">
            <?php foreach ($restaurants as $restaurant): ?>
                <?php
                    $outsideImage = asset_or_placeholder($restaurant['images']['outside'], $restaurant['name'] . ' exterior');
                    $insideImage = asset_or_placeholder($restaurant['images']['inside'], $restaurant['name'] . ' interior');
                    $dish1 = asset_or_placeholder($restaurant['images']['dish1'], $restaurant['featured_dishes'][0] ?? 'Dish 1');
                    $dish2 = asset_or_placeholder($restaurant['images']['dish2'], $restaurant['featured_dishes'][1] ?? 'Dish 2');
                    $dish3 = asset_or_placeholder($restaurant['images']['dish3'], $restaurant['featured_dishes'][2] ?? 'Dish 3');
                    $cardId = 'restaurant-' . e($restaurant['slug']);
                ?>

                <article class="card expandable-card">
                    <button
                        class="expand-toggle"
                        type="button"
                        data-target="<?php echo $cardId; ?>"
                        aria-expanded="false"
                        aria-controls="<?php echo $cardId; ?>"
                    >
                        <span class="sr-only">Toggle restaurant details for <?php echo e($restaurant['name']); ?></span>
                    </button>

                    <div class="card-image-wrap">
                        <img class="card-image" src="<?php echo e($outsideImage); ?>" alt="<?php echo e($restaurant['name']); ?>">
                    </div>

                    <div class="card-body">
                        <p class="card-kicker"><?php echo e($restaurant['cuisine']); ?></p>
                        <h2 class="card-title"><?php echo e($restaurant['name']); ?></h2>
                        <p class="card-meta"><strong>Hours:</strong> <?php echo e($restaurant['hours']); ?></p>
                        <p class="card-meta"><strong>Address Multiple locations here's one:</strong> <?php echo e($restaurant['address']); ?></p>
                    </div>

                    <div class="card-expand-content" id="<?php echo $cardId; ?>">
                        <div class="expanded-section">
                            <p class="expanded-description"><?php echo e($restaurant['description']); ?></p>

                            <div class="media-strip">
                                <div class="media-card">
                                    <img src="<?php echo e($dish1); ?>" alt="<?php echo e($restaurant['featured_dishes'][0] ?? 'Featured dish'); ?>">
                                    <p><?php echo e($restaurant['featured_dishes'][0] ?? 'Featured dish'); ?></p>
                                </div>

                                <div class="media-card">
                                    <img src="<?php echo e($dish2); ?>" alt="<?php echo e($restaurant['featured_dishes'][1] ?? 'Featured dish'); ?>">
                                    <p><?php echo e($restaurant['featured_dishes'][1] ?? 'Featured dish'); ?></p>
                                </div>

                                <div class="media-card">
                                    <img src="<?php echo e($dish3); ?>" alt="<?php echo e($restaurant['featured_dishes'][2] ?? 'Featured dish'); ?>">
                                    <p><?php echo e($restaurant['featured_dishes'][2] ?? 'Featured dish'); ?></p>
                                </div>
                            </div>

                            <div class="expanded-split">
                                <div>
                                    <h3>Inside the restaurant</h3>
                                    <img class="detail-image" src="<?php echo e($insideImage); ?>" alt="<?php echo e($restaurant['name']); ?> interior">
                                </div>

                                <div>
                                    <h3>Short Menu Preview</h3>
                                    <ul class="menu-list">
                                        <?php foreach ($restaurant['menu_preview'] as $menuItem): ?>
                                            <li><?php echo e($menuItem); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>