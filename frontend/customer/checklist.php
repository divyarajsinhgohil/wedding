<?php
require_once __DIR__ . '/../includes/config.php';
$pageTitle  = 'Wedding checklist';
$activeSide = 'checklist';
require __DIR__ . '/includes/layout_top.php';

$today    = date('Y-m-d');
$allTasks = array_merge(...array_values($taskGroups));
$overdue  = count(array_filter($allTasks, fn($t) => !$t['is_completed'] && $t['due_date'] < $today));
?>

<div class="app-head">
    <div>
        <h1>Wedding checklist</h1>
        <p>Tasks grouped by how far ahead they're usually done.</p>
    </div>
    <div class="app-head-actions">
        <a href="#addTask" class="btn btn-primary"><i class="fas fa-plus"></i> Add task</a>
    </div>
</div>

<section class="panel" data-checklist>
    <div class="checklist-head">
        <div class="ring" data-ring style="--v:0">0%</div>
        <div style="flex:1">
            <h3 class="mb-1" style="font-size:1.6rem"><span data-done-count>0 of <?= count($allTasks) ?></span> tasks done</h3>
            <div class="progress mb-1" style="max-width:420px"><span data-check-bar style="width:0; background:var(--success)"></span></div>
            <div class="flex gap-1 wrap">
                <?php if ($overdue): ?><span class="badge badge-danger dot"><?= $overdue ?> overdue</span><?php endif; ?>
                <span class="badge"><?= date('j M', strtotime($customer['wedding_date'])) ?> wedding</span>
            </div>
        </div>
    </div>

    <?php $n = 0; foreach ($taskGroups as $group => $tasks): ?>
        <div class="task-group">
            <h4><?= e($group) ?> <small></small></h4>
            <ul class="task-list">
                <?php foreach ($tasks as $t): $n++; $late = !$t['is_completed'] && $t['due_date'] < $today; ?>
                    <li class="task">
                        <input type="checkbox" id="t<?= $n ?>" <?= $t['is_completed'] ? 'checked' : '' ?>>
                        <label class="t-body" for="t<?= $n ?>">
                            <div class="t-title"><?= e($t['title']) ?></div>
                            <div class="t-due <?= $late ? 'overdue' : '' ?>"><i class="far fa-calendar"></i> <?= $late ? 'Overdue · ' : '' ?><?= date('j M Y', strtotime($t['due_date'])) ?></div>
                        </label>
                        <div class="t-actions">
                            <button type="button" aria-label="Edit task"><i class="far fa-edit"></i></button>
                            <button type="button" aria-label="Delete task"><i class="far fa-trash-alt"></i></button>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>

    <!-- tasks table: title, due_date, is_completed -->
    <form class="inline-form" id="addTask" method="post" action="#" onsubmit="event.preventDefault(); this.reset();">
        <label class="sr-only" for="ntTitle">Task</label>
        <input id="ntTitle" class="input" name="title" placeholder="New task, e.g. Book mehndi artist" required>
        <label class="sr-only" for="ntDue">Due date</label>
        <input id="ntDue" class="input" type="date" name="due_date">
        <label class="sr-only" for="ntGroup">Group</label>
        <select id="ntGroup" class="select" name="group"><?php foreach (array_keys($taskGroups) as $g): ?><option><?= e($g) ?></option><?php endforeach; ?></select>
        <button class="btn btn-primary" type="submit"><i class="fas fa-plus"></i> Add</button>
    </form>
</section>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
