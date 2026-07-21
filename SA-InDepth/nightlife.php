<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/data/nightlife.php';

$pageTitle = 'Nightlife';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <p class="eyebrow">After Hours</p>
        <h1>Nightlife in San Antonio</h1>
        <p class="page-copy">
            This page keeps the same card-based language as the rest of the site while focusing on curated nightlife spots.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="card-grid">
            <?php foreach ($nightlifeSpots as $spot): ?>
                <?php
                    $image = asset_or_placeholder($spot['image'], $spot['name']);
                    $cardId = 'nightlife-' . e($spot['slug']);
                ?>

                <article class="card expandable-card">
                    <button
                        class="expand-toggle"
                        type="button"
                        data-target="<?php echo e($cardId); ?>"
                        aria-expanded="false"
                        aria-controls="<?php echo e($cardId); ?>"
                    >
                        <span class="sr-only">Toggle nightlife details for <?php echo e($spot['name']); ?></span>
                    </button>

                    <div class="card-image-wrap">
                        <img class="card-image" src="<?php echo e($image); ?>" alt="<?php echo e($spot['name']); ?>">
                    </div>

                    <div class="card-body">
                        <p class="card-kicker"><?php echo e($spot['category']); ?></p>
                        <h2 class="card-title"><?php echo e($spot['name']); ?></h2>
                        <p class="card-meta"><strong>Area:</strong> <?php echo e($spot['area']); ?></p>
                        <p class="card-meta"><strong>Hours:</strong> <?php echo e($spot['hours']); ?></p>
                    </div>

                    <div class="card-expand-content" id="<?php echo e($cardId); ?>">
                        <div class="expanded-section">
                            <p><?php echo e($spot['description']); ?></p>
                            <ul class="menu-list">
                                <?php foreach ($spot['highlights'] as $highlight): ?>
                                    <li><?php echo e($highlight); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>