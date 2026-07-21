<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Events';
$eventsData = get_ticketmaster_events(8);
$events = $eventsData['events'];
$eventsError = $eventsData['error'];

$groupedEvents = split_events_by_date($events);
$featuredSoon = $groupedEvents['featuredSoon'];
$upcomingLater = $groupedEvents['upcomingLater'];

require_once __DIR__ . '/includes/header.php';

function render_event_cards(array $eventsToRender): void
{
    foreach ($eventsToRender as $index => $event) {
        $eventId = 'event-' . md5(($event['id'] ?? '') . '-' . $index);
        $image = event_image($event);
        $title = $event['name'] ?? 'Untitled Event';
        $dateText = format_event_date($event);
        $venue = event_venue($event);
        $location = event_location($event);
        $link = $event['url'] ?? '';
        $segment = event_category($event);
        ?>
        <article class="card expandable-card">
            <button
                class="expand-toggle"
                type="button"
                data-target="<?php echo e($eventId); ?>"
                aria-expanded="false"
                aria-controls="<?php echo e($eventId); ?>"
            >
                <span class="sr-only">Toggle event details for <?php echo e($title); ?></span>
            </button>

            <div class="card-image-wrap">
                <img class="card-image" src="<?php echo e($image); ?>" alt="<?php echo e($title); ?>">
            </div>

            <div class="card-body">
                <p class="card-kicker"><?php echo e($segment); ?></p>
                <h2 class="card-title"><?php echo e($title); ?></h2>
                <p class="card-meta"><strong>Date:</strong> <?php echo e($dateText); ?></p>
                <p class="card-meta"><strong>Venue:</strong> <?php echo e($venue); ?></p>
            </div>

            <div class="card-expand-content" id="<?php echo e($eventId); ?>">
                <div class="expanded-section">
                    <p><strong>Location:</strong> <?php echo e($location); ?></p>
                    <p><strong>Type:</strong> <?php echo e($segment); ?></p>

                    <?php if (!empty($event['dates']['start']['localTime'])): ?>
                        <p><strong>Start Time:</strong> <?php echo e(format_event_time($event)); ?></p>
                    <?php endif; ?>

                    <?php if (!empty($event['info'])): ?>
                        <p><?php echo e($event['info']); ?></p>
                    <?php endif; ?>

                    <?php if ($link): ?>
                        <p class="expanded-link-row">
                            <a class="btn btn-outline" href="<?php echo e($link); ?>" target="_blank" rel="noopener noreferrer">
                                View Event Details
                            </a>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </article>
        <?php
    }
}
?>

<section class="page-banner">
    <div class="container">
        <p class="eyebrow">Live Events</p>
        <h1>Upcoming Events in San Antonio</h1>
        <p class="page-copy">
            Browse local events happening soon and see what is coming up next around the city.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($eventsError): ?>
            <div class="message message-warning">
                <p><strong>Heads up:</strong> <?php echo e($eventsError); ?></p>
            </div>
        <?php endif; ?>

        <?php if (empty($featuredSoon) && empty($upcomingLater)): ?>
            <div class="message">
                <p>No event data is being displayed right now.</p>
            </div>
        <?php else: ?>

            <?php if (!empty($featuredSoon)): ?>
                <div class="section-heading">
                    <p class="eyebrow">Happening Soon</p>
                    <h2>Events Coming Up Right Away</h2>
                </div>

                <div class="card-grid">
                    <?php render_event_cards($featuredSoon); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($upcomingLater)): ?>
                <div class="section-heading" style="margin-top: 3rem;">
                    <p class="eyebrow">More Upcoming Events</p>
                    <h2>Events a Little Further Out</h2>
                </div>

                <div class="card-grid">
                    <?php render_event_cards($upcomingLater); ?>
                </div>
            <?php endif; ?>

        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>