<?php
require_once __DIR__ . '/../includes/config.php';
$pageTitle  = 'Budget planner';
$activeSide = 'budget';
require __DIR__ . '/includes/layout_top.php';

$total     = $customer['estimated_budget'];
$allocated = array_sum(array_column($budgetItems, 'estimated_amount'));
$spent     = array_sum(array_column($budgetItems, 'actual_amount'));
$remaining = $total - $spent;

// Conic-gradient donut of actual spend per category
$palette = ['#7a1f3d', '#c29a4a', '#2e7a56', '#2a6a8c', '#b4607c', '#d9b77a', '#7d6a9b', '#c9b8ad'];
$stops = [];
$acc = 0;
foreach ($budgetItems as $i => $b) {
    $share = $spent ? $b['actual_amount'] / $spent * 100 : 0;
    $stops[] = $palette[$i % count($palette)] . ' ' . round($acc, 2) . '% ' . round($acc + $share, 2) . '%';
    $acc += $share;
}
$suggested = ['Venue' => 30, 'Catering' => 25, 'Clothing & Jewellery' => 15, 'Decoration' => 10, 'Photography' => 8, 'Everything else' => 12];
?>

<div class="app-head">
    <div>
        <h1>Budget planner</h1>
        <p>Plan each category, then log what you actually pay.</p>
    </div>
    <div class="app-head-actions">
        <a href="#" class="btn btn-light"><i class="far fa-file-pdf"></i> Download PDF</a>
        <button class="btn btn-primary" type="button" data-drawer-open><i class="fas fa-plus"></i> Add expense</button>
    </div>
</div>

<div class="alert alert-success mb-3" data-demo-msg hidden><i class="fas fa-check-circle"></i><div><b>Expense saved.</b> Your totals have been updated.</div></div>

<div class="stat-grid">
    <div class="stat-card">
        <div class="sc-top"><span class="sc-label">Total budget</span><span class="sc-icon"><i class="fas fa-piggy-bank"></i></span></div>
        <div class="sc-value"><?= inr($total) ?></div>
        <div class="sc-sub">Set in <a href="<?= url('customer/wedding.php') ?>">My wedding</a></div>
    </div>
    <div class="stat-card">
        <div class="sc-top"><span class="sc-label">Planned</span><span class="sc-icon gold"><i class="fas fa-clipboard-list"></i></span></div>
        <div class="sc-value"><?= inr($allocated) ?></div>
        <div class="sc-sub"><?= round($allocated / $total * 100) ?>% of budget allocated</div>
    </div>
    <div class="stat-card">
        <div class="sc-top"><span class="sc-label">Spent so far</span><span class="sc-icon blue"><i class="fas fa-receipt"></i></span></div>
        <div class="sc-value"><?= inr($spent) ?></div>
        <div class="progress progress-thin"><span style="width:<?= round($spent / $total * 100) ?>%"></span></div>
    </div>
    <div class="stat-card">
        <div class="sc-top"><span class="sc-label">Remaining</span><span class="sc-icon green"><i class="fas fa-coins"></i></span></div>
        <div class="sc-value text-success"><?= inr($remaining) ?></div>
        <div class="sc-sub">Left to spend</div>
    </div>
</div>

<div class="dash-grid">
    <section class="panel">
        <div class="panel-head"><h3>Expenses by category</h3><span class="text-muted small"><?= count($budgetItems) ?> categories</span></div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Category</th><th class="num">Estimated</th><th class="num">Actual</th><th class="num">Difference</th><th style="min-width:120px">Used</th><th></th></tr></thead>
                <tbody>
                    <?php foreach ($budgetItems as $i => $b):
                        $diff = $b['estimated_amount'] - $b['actual_amount'];
                        $pct  = $b['estimated_amount'] ? round($b['actual_amount'] / $b['estimated_amount'] * 100) : 0; ?>
                        <tr>
                            <td>
                                <div class="flex items-center gap-1"><i style="width:10px;height:10px;border-radius:3px;background:<?= $palette[$i % count($palette)] ?>"></i><strong class="fw-600"><?= e($b['category_name']) ?></strong></div>
                                <?php if ($b['notes']): ?><small class="text-muted"><?= e($b['notes']) ?></small><?php endif; ?>
                            </td>
                            <td class="num"><?= inr($b['estimated_amount']) ?></td>
                            <td class="num"><?= inr($b['actual_amount']) ?></td>
                            <td class="num <?= $diff < 0 ? 'text-danger' : 'text-success' ?>"><?= $diff >= 0 ? '' : '−' ?><?= inr(abs($diff)) ?></td>
                            <td><div class="progress progress-thin <?= $pct > 100 ? 'over' : ($pct >= 90 ? '' : ($pct >= 50 ? 'gold' : 'green')) ?>"><span style="width:<?= min(100, $pct) ?>%"></span></div><small class="text-muted"><?= $pct ?>%</small></td>
                            <td><div class="row-actions"><button type="button" aria-label="Edit <?= e($b['category_name']) ?>"><i class="far fa-edit"></i></button><button type="button" aria-label="Delete <?= e($b['category_name']) ?>"><i class="far fa-trash-alt"></i></button></div></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr><td>Total</td><td class="num"><?= inr($allocated) ?></td><td class="num"><?= inr($spent) ?></td><td class="num text-success"><?= inr($allocated - $spent) ?></td><td colspan="2"></td></tr>
                </tfoot>
            </table>
        </div>
    </section>

    <div class="grid" style="align-content:start">
        <section class="panel">
            <div class="panel-head"><h3>Where it's going</h3></div>
            <div class="panel-body">
                <div class="donut" style="background:conic-gradient(<?= implode(', ', $stops) ?>); margin:0 auto 22px">
                    <div class="donut-center"><b><?= round($spent / 100000, 1) ?>L</b><small>spent</small></div>
                </div>
                <ul class="legend">
                    <?php foreach ($budgetItems as $i => $b): if (!$b['actual_amount']) continue; ?>
                        <li><i style="background:<?= $palette[$i % count($palette)] ?>"></i><?= e($b['category_name']) ?><b><?= round($b['actual_amount'] / $spent * 100) ?>%</b></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>

        <section class="panel">
            <div class="panel-head"><h3><i class="fas fa-magic text-maroon"></i>&nbsp; Suggested split</h3><span class="badge badge-gold">Beta</span></div>
            <div class="panel-body">
                <p class="small text-muted">A typical split for a <?= inr($total) ?> wedding with 300 guests. Use it as a starting point.</p>
                <div class="budget-rows">
                    <?php foreach ($suggested as $name => $pct): ?>
                        <div class="budget-row">
                            <div class="mini-row"><b><?= e($name) ?></b><span><?= $pct ?>% · <?= inr($total * $pct / 100) ?></span></div>
                            <div class="progress progress-thin gold"><span style="width:<?= $pct * 3 ?>%"></span></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Add expense drawer (budgets table) -->
<div class="drawer" role="dialog" aria-modal="true" aria-labelledby="drawerTitle">
    <div class="drawer-head"><h3 id="drawerTitle">Add expense</h3><button class="btn btn-ghost btn-icon" type="button" data-drawer-close aria-label="Close"><i class="fas fa-times"></i></button></div>
    <form class="drawer-body" id="expenseForm" method="post" action="#" data-demo>
        <div class="field">
            <label for="eCat">Category</label>
            <input id="eCat" class="input" name="category_name" list="budgetCats" placeholder="e.g. Catering" required>
            <datalist id="budgetCats"><?php foreach ($categories as $c): ?><option value="<?= e($c['name']) ?>"><?php endforeach; ?></datalist>
        </div>
        <div class="form-row">
            <div class="field"><label for="eEst">Estimated (₹)</label><input id="eEst" class="input" type="number" min="0" step="1000" name="estimated_amount" placeholder="0"></div>
            <div class="field"><label for="eAct">Actual (₹)</label><input id="eAct" class="input" type="number" min="0" step="1000" name="actual_amount" placeholder="0"></div>
        </div>
        <div class="field"><label for="eNotes">Notes</label><textarea id="eNotes" class="textarea" name="notes" rows="3" placeholder="Advance paid, balance due on…"></textarea></div>
    </form>
    <div class="drawer-foot"><button class="btn btn-ghost" type="button" data-drawer-close>Cancel</button><button class="btn btn-primary" type="submit" form="expenseForm">Save expense</button></div>
</div>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
