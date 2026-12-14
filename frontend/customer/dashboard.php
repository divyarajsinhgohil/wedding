<?php
require_once __DIR__ . '/../includes/config.php';
$pageTitle  = 'Dashboard';
$activeSide = 'dashboard';
require __DIR__ . '/includes/layout_top.php';

// Summary numbers (in the real app: SUM / COUNT queries on budgets, guests, tasks, bookings)
$totalBudget = $customer['estimated_budget'];
$spent       = array_sum(array_column($budgetItems, 'actual_amount'));
$spentPct    = round($spent / $totalBudget * 100);

$rsvp = ['attending' => 212, 'pending' => 64, 'declined' => 24];
$invited = array_sum($rsvp);

$allTasks  = array_merge(...array_values($taskGroups));
$doneTasks = count(array_filter($allTasks, fn($t) => $t['is_completed']));
$upcoming  = array_slice(array_values(array_filter($allTasks, fn($t) => !$t['is_completed'])), 0, 5);
$today     = date('Y-m-d');

$confirmed = count(array_filter($bookings, fn($b) => $b['status'] === 'confirmed'));
$pending   = count(array_filter($bookings, fn($b) => $b['status'] === 'pending'));
$daysLeft  = (int)ceil((strtotime($customer['wedding_date']) - strtotime($today)) / 86400);
$hour      = (int)date('G');
$greeting  = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
?>

<div class="app-head">
    <div>
        <h1><?= $greeting ?>, <?= e(explode(' ', $customer['name'])[0]) ?></h1>
        <p>Here's where your wedding plan stands today.</p>
    </div>
    <div class="app-head-actions">
        <a href="<?= url('vendors.php') ?>" class="btn btn-light"><i class="fas fa-search"></i> Find vendors</a>
        <a href="<?= url('customer/budget.php') ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Add expense</a>
    </div>
</div>

<section class="welcome-card">
    <div>
        <h2><?= e($customer['plan_title']) ?></h2>
        <p><?= $daysLeft ?> days to go. <?= $pending ?> booking requests are waiting for vendors to reply.</p>
        <div class="welcome-meta">
            <span><i class="far fa-calendar"></i><?= date('l, j F Y', strtotime($customer['wedding_date'])) ?></span>
            <span><i class="fas fa-map-marker-alt"></i><?= e($customer['venue_location']) ?></span>
            <span><i class="fas fa-users"></i><?= $invited ?> guests invited</span>
        </div>
    </div>
    <div class="countdown" data-countdown="<?= e($customer['wedding_date']) ?>" aria-label="Countdown to the wedding">
        <div><b data-d>--</b><small>Days</small></div>
        <div><b data-h>--</b><small>Hours</small></div>
        <div><b data-m>--</b><small>Mins</small></div>
        <div><b data-s>--</b><small>Secs</small></div>
    </div>
</section>

<div class="stat-grid">
    <div class="stat-card">
        <div class="sc-top"><span class="sc-label">Budget spent</span><span class="sc-icon"><i class="fas fa-wallet"></i></span></div>
        <div class="sc-value"><?= inr($spent) ?></div>
        <div class="progress progress-thin"><span style="width:<?= $spentPct ?>%"></span></div>
        <div class="sc-sub"><?= $spentPct ?>% of <?= inr($totalBudget) ?></div>
    </div>
    <div class="stat-card">
        <div class="sc-top"><span class="sc-label">Guests attending</span><span class="sc-icon green"><i class="fas fa-user-check"></i></span></div>
        <div class="sc-value"><?= $rsvp['attending'] ?> <small>/ <?= $invited ?></small></div>
        <div class="progress progress-thin green"><span style="width:<?= round($rsvp['attending'] / $invited * 100) ?>%"></span></div>
        <div class="sc-sub"><?= $rsvp['pending'] ?> still to reply</div>
    </div>
    <div class="stat-card">
        <div class="sc-top"><span class="sc-label">Checklist</span><span class="sc-icon gold"><i class="fas fa-tasks"></i></span></div>
        <div class="sc-value"><?= $doneTasks ?> <small>/ <?= count($allTasks) ?> tasks</small></div>
        <div class="progress progress-thin gold"><span style="width:<?= round($doneTasks / count($allTasks) * 100) ?>%"></span></div>
        <div class="sc-sub">2 tasks overdue</div>
    </div>
    <div class="stat-card">
        <div class="sc-top"><span class="sc-label">Bookings</span><span class="sc-icon blue"><i class="fas fa-calendar-check"></i></span></div>
        <div class="sc-value"><?= $confirmed ?> <small>confirmed</small></div>
        <div class="progress progress-thin" style="background:var(--warning-tint)"><span style="width:<?= round($confirmed / count($bookings) * 100) ?>%; background:var(--info)"></span></div>
        <div class="sc-sub"><?= $pending ?> pending &middot; <?= count($bookings) ?> sent</div>
    </div>
</div>

<div class="dash-grid">
    <section class="panel">
        <div class="panel-head"><h3>Budget by category</h3><a href="<?= url('customer/budget.php') ?>">Open budget <i class="fas fa-arrow-right"></i></a></div>
        <div class="panel-body budget-rows">
            <?php foreach (array_slice($budgetItems, 0, 6) as $b):
                $pct = $b['estimated_amount'] ? round($b['actual_amount'] / $b['estimated_amount'] * 100) : 0; ?>
                <div class="budget-row">
                    <div class="mini-row"><b><?= e($b['category_name']) ?></b><span><?= inr($b['actual_amount']) ?> of <?= inr($b['estimated_amount']) ?></span></div>
                    <div class="progress <?= $pct >= 90 ? '' : ($pct >= 50 ? 'gold' : 'green') ?>"><span style="width:<?= min(100, $pct) ?>%"></span></div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head"><h3>RSVP status</h3><a href="<?= url('customer/guests.php') ?>">Guest list <i class="fas fa-arrow-right"></i></a></div>
        <div class="panel-body">
            <div class="donut-wrap">
                <div class="donut" style="--a:<?= round($rsvp['attending'] / $invited * 100) ?>; --p:<?= round($rsvp['pending'] / $invited * 100) ?>">
                    <div class="donut-center"><b><?= $invited ?></b><small>invited</small></div>
                </div>
                <ul class="legend">
                    <li><i style="background:var(--success)"></i>Attending<b><?= $rsvp['attending'] ?></b></li>
                    <li><i style="background:var(--gold)"></i>Awaiting reply<b><?= $rsvp['pending'] ?></b></li>
                    <li><i style="background:#e7c8cf"></i>Declined<b><?= $rsvp['declined'] ?></b></li>
                </ul>
            </div>
            <a href="<?= url('customer/guests.php') ?>" class="btn btn-whatsapp btn-sm btn-block mt-3"><i class="fab fa-whatsapp"></i> Remind <?= $rsvp['pending'] ?> guests on WhatsApp</a>
        </div>
    </section>
</div>

<div class="dash-grid">
    <section class="panel">
        <div class="panel-head"><h3>Recent bookings</h3><a href="<?= url('customer/bookings.php') ?>">All bookings <i class="fas fa-arrow-right"></i></a></div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Vendor</th><th>Event date</th><th class="num">Amount</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach (array_slice($bookings, 0, 4) as $b): ?>
                        <tr>
                            <td><div class="cell-user"><img class="cell-thumb" src="<?= img($b['image']) ?>" alt=""><div><strong><?= e($b['vendor']) ?></strong><small><?= e($b['service']) ?></small></div></div></td>
                            <td><?= date('j M Y', strtotime($b['event_date'])) ?></td>
                            <td class="num"><?= inr($b['total_amount']) ?></td>
                            <td><?= status_pill($b['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel" data-checklist>
        <div class="panel-head"><h3>Up next</h3><a href="<?= url('customer/checklist.php') ?>">Checklist <i class="fas fa-arrow-right"></i></a></div>
        <ul class="task-list panel-body" style="padding-block:6px">
            <?php foreach ($upcoming as $i => $t): $late = $t['due_date'] < $today; ?>
                <li class="task">
                    <input type="checkbox" id="dt<?= $i ?>" aria-label="Mark “<?= e($t['title']) ?>” done">
                    <label class="t-body" for="dt<?= $i ?>">
                        <div class="t-title"><?= e($t['title']) ?></div>
                        <div class="t-due <?= $late ? 'overdue' : '' ?>"><i class="far fa-clock"></i> <?= $late ? 'Overdue · ' : 'Due ' ?><?= date('j M', strtotime($t['due_date'])) ?></div>
                    </label>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
</div>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
