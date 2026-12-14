<?php
require_once __DIR__ . '/../includes/config.php';
$pageTitle  = 'Guest list';
$activeSide = 'guests';
require __DIR__ . '/includes/layout_top.php';

$rsvp = ['attending' => 212, 'pending' => 64, 'declined' => 24];
$sideLabel = ['bride' => "Bride's side", 'groom' => "Groom's side", 'mutual' => 'Mutual'];
$sideClass = ['bride' => 'badge-maroon', 'groom' => 'badge-info', 'mutual' => ''];
$counts = array_count_values(array_column($guests, 'rsvp_status'));
?>

<div class="app-head">
    <div>
        <h1>Guest list</h1>
        <p>142 families &middot; <?= array_sum($rsvp) ?> guests invited</p>
    </div>
    <div class="app-head-actions">
        <a href="#" class="btn btn-light"><i class="fas fa-file-import"></i> Import CSV</a>
        <button class="btn btn-primary" type="button" data-drawer-open><i class="fas fa-user-plus"></i> Add guest</button>
    </div>
</div>

<div class="alert alert-success mb-3" data-demo-msg hidden><i class="fas fa-check-circle"></i><div><b>Guest added.</b> You can send them an invite from the list.</div></div>

<div class="stat-grid">
    <div class="stat-card"><div class="sc-top"><span class="sc-label">Invited</span><span class="sc-icon"><i class="fas fa-envelope-open-text"></i></span></div><div class="sc-value"><?= array_sum($rsvp) ?></div><div class="sc-sub">142 families</div></div>
    <div class="stat-card"><div class="sc-top"><span class="sc-label">Attending</span><span class="sc-icon green"><i class="fas fa-user-check"></i></span></div><div class="sc-value"><?= $rsvp['attending'] ?></div><div class="sc-sub"><?= round($rsvp['attending'] / array_sum($rsvp) * 100) ?>% confirmed</div></div>
    <div class="stat-card"><div class="sc-top"><span class="sc-label">Awaiting reply</span><span class="sc-icon gold"><i class="fas fa-hourglass-half"></i></span></div><div class="sc-value"><?= $rsvp['pending'] ?></div><div class="sc-sub">Send a reminder</div></div>
    <div class="stat-card"><div class="sc-top"><span class="sc-label">Declined</span><span class="sc-icon blue"><i class="fas fa-user-times"></i></span></div><div class="sc-value"><?= $rsvp['declined'] ?></div><div class="sc-sub">Can't make it</div></div>
</div>

<section class="panel">
    <div class="panel-tools">
        <div class="input-icon"><i class="fas fa-search"></i><label class="sr-only" for="gSearch">Search guests</label><input id="gSearch" class="input" type="search" placeholder="Search by name, phone or email" data-search="#guestTable"></div>
        <div class="pill-tabs" data-filter-tabs="#guestTable">
            <button type="button" class="active" data-filter="all">All <span><?= count($guests) ?></span></button>
            <button type="button" data-filter="attending">Attending <span><?= $counts['attending'] ?? 0 ?></span></button>
            <button type="button" data-filter="pending">Pending <span><?= $counts['pending'] ?? 0 ?></span></button>
            <button type="button" data-filter="declined">Declined <span><?= $counts['declined'] ?? 0 ?></span></button>
        </div>
        <label class="sr-only" for="gSide">Side</label>
        <select id="gSide" class="select"><option>All sides</option><option>Bride's side</option><option>Groom's side</option><option>Mutual</option></select>
    </div>
    <div class="table-wrap">
        <table class="table" id="guestTable">
            <thead><tr><th>Guest</th><th>Phone</th><th>Side</th><th class="num">Party</th><th>RSVP</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($guests as $g): ?>
                    <tr data-status="<?= e($g['rsvp_status']) ?>">
                        <td><div class="cell-user"><span class="avatar avatar-initials"><?= initials($g['guest_name']) ?></span><div><strong><?= e($g['guest_name']) ?></strong><small><?= e($g['email'] ?: 'No email') ?></small></div></div></td>
                        <td style="white-space:nowrap"><?= e($g['phone']) ?></td>
                        <td><span class="badge <?= $sideClass[$g['side']] ?>"><?= $sideLabel[$g['side']] ?></span></td>
                        <td class="num"><?= (int)$g['party'] ?></td>
                        <td><?= status_pill($g['rsvp_status']) ?></td>
                        <td>
                            <div class="row-actions">
                                <a href="https://wa.me/<?= preg_replace('/\D/', '', $g['phone']) ?>" target="_blank" rel="noopener" aria-label="WhatsApp <?= e($g['guest_name']) ?>"><i class="fab fa-whatsapp"></i></a>
                                <button type="button" aria-label="Edit <?= e($g['guest_name']) ?>"><i class="far fa-edit"></i></button>
                                <button type="button" aria-label="Delete <?= e($g['guest_name']) ?>"><i class="far fa-trash-alt"></i></button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="panel-tools" style="border-top:1px solid var(--line-2); border-bottom:0; justify-content:space-between">
        <span class="small text-muted">Showing 1–<?= count($guests) ?> of 142 families</span>
        <div class="flex gap-1"><button class="btn btn-light btn-sm" type="button" disabled>Previous</button><button class="btn btn-light btn-sm" type="button">Next</button></div>
    </div>
</section>

<!-- Add guest drawer (guests table) -->
<div class="drawer" role="dialog" aria-modal="true" aria-labelledby="drawerTitle">
    <div class="drawer-head"><h3 id="drawerTitle">Add guest</h3><button class="btn btn-ghost btn-icon" type="button" data-drawer-close aria-label="Close"><i class="fas fa-times"></i></button></div>
    <form class="drawer-body" id="guestForm" method="post" action="#" data-demo>
        <div class="field"><label for="gName">Guest or family name</label><input id="gName" class="input" name="guest_name" required></div>
        <div class="form-row">
            <div class="field"><label for="gPhone">Phone</label><input id="gPhone" class="input" type="tel" name="phone" placeholder="+91"></div>
            <div class="field"><label for="gEmail">Email</label><input id="gEmail" class="input" type="email" name="email"></div>
        </div>
        <div class="field">
            <span class="label">Side</span>
            <div class="radio-cards">
                <label><input type="radio" name="side" value="bride"><span>Bride</span></label>
                <label><input type="radio" name="side" value="groom"><span>Groom</span></label>
                <label><input type="radio" name="side" value="mutual" checked><span>Mutual</span></label>
            </div>
        </div>
        <div class="form-row">
            <div class="field"><label for="gParty">Party size</label><input id="gParty" class="input" type="number" min="1" name="party" value="1"></div>
            <div class="field"><label for="gRsvp">RSVP</label><select id="gRsvp" class="select" name="rsvp_status"><option value="pending">Pending</option><option value="attending">Attending</option><option value="declined">Declined</option></select></div>
        </div>
    </form>
    <div class="drawer-foot"><button class="btn btn-ghost" type="button" data-drawer-close>Cancel</button><button class="btn btn-primary" type="submit" form="guestForm">Save guest</button></div>
</div>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
