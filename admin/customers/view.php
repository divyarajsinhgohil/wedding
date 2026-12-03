<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../../config/migrate.php';

$pdo = getDB();
ensure_feature_request_tables($pdo);

$customerId = (int)($_GET['id'] ?? 0);
if ($customerId <= 0) {
    set_flash('warning', 'Invalid customer ID.');
    redirect(ADMIN_URL . '/customers/customers.php');
}

$cStmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'customer' LIMIT 1");
$cStmt->execute([$customerId]);
$customer = $cStmt->fetch();
if (!$customer) {
    set_flash('danger', 'Customer not found.');
    redirect(ADMIN_URL . '/customers/customers.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $action    = $_POST['action'] ?? '';
    $requestId = (int)($_POST['request_id'] ?? 0);

    if ($action === 'assign_items' && $requestId > 0) {
        $vendorIds = $_POST['vendor_id'] ?? [];
        $prices    = $_POST['assigned_price'] ?? [];
        $statuses  = $_POST['item_status'] ?? [];

        // Fetch vendor commission percentages
        $vCommMap = [];
        foreach ($pdo->query("SELECT id, commission_percent FROM vendors")->fetchAll() as $vr) {
            $vCommMap[(int)$vr['id']] = (float)$vr['commission_percent'];
        }

        $updItem = $pdo->prepare("
            UPDATE customer_request_items
            SET assigned_vendor_id = ?, assigned_price = ?, commission_percent = ?, commission_amount = ?, item_status = ?
            WHERE id = ? AND request_id = ?
        ");

        foreach ($vendorIds as $itemId => $vId) {
            $itemId = (int)$itemId;
            $vIdInt = (int)$vId > 0 ? (int)$vId : null;
            $price  = isset($prices[$itemId]) && $prices[$itemId] !== '' ? (float)$prices[$itemId] : 0.0;
            $st     = $statuses[$itemId] ?? ($vIdInt ? 'assigned' : 'pending');
            if (!in_array($st, ['pending', 'approved', 'assigned', 'rejected'], true)) {
                $st = 'pending';
            }
            if ($vIdInt !== null && $st === 'pending') {
                $st = 'assigned';
            }

            $commPct = ($vIdInt !== null && isset($vCommMap[$vIdInt])) ? $vCommMap[$vIdInt] : 0.0;
            $commAmt = ($vIdInt !== null && $st !== 'rejected') ? round($price * $commPct / 100, 2) : 0.0;

            $updItem->execute([$vIdInt, $price > 0 ? $price : null, $commPct, $commAmt, $st, $itemId, $requestId]);
        }

        $totStmt = $pdo->prepare("
            SELECT COALESCE(SUM(COALESCE(assigned_price, customer_price)), 0)
            FROM customer_request_items
            WHERE request_id = ? AND item_status != 'rejected'
        ");
        $totStmt->execute([$requestId]);
        $newTotal = (float)$totStmt->fetchColumn();

        $reqStatus = $_POST['request_status'] ?? 'assigned';
        if (!in_array($reqStatus, ['pending', 'approved', 'assigned', 'completed'], true)) {
            $reqStatus = 'assigned';
        }

        $pdo->prepare("UPDATE customer_requests SET total_price = ?, status = ? WHERE id = ? AND customer_id = ?")
            ->execute([$newTotal, $reqStatus, $requestId, $customerId]);

        set_flash('success', 'Vendor assignments, prices, and commission profit saved!');
    }

    redirect(ADMIN_URL . '/customers/view.php?id=' . $customerId);
}

$pageTitle = 'Customer Details - ' . $customer['name'];

$approvedVendors = $pdo->query("
    SELECT v.id, v.business_name, v.category_id, v.city, v.starting_price, v.commission_percent, c.name AS category_name
    FROM vendors v
    LEFT JOIN categories c ON c.id = v.category_id
    WHERE v.approval_status = 'approved'
    ORDER BY v.business_name ASC
")->fetchAll();

$rStmt = $pdo->prepare("SELECT * FROM customer_requests WHERE customer_id = ? ORDER BY created_at DESC");
$rStmt->execute([$customerId]);
$requests = $rStmt->fetchAll();

$itemsByRequest = [];
if (!empty($requests)) {
    $reqIds = array_column($requests, 'id');
    $ph = implode(',', array_fill(0, count($reqIds), '?'));
    $iStmt = $pdo->prepare("
        SELECT cri.*, c.name AS category_name, v.business_name AS assigned_vendor_name
        FROM customer_request_items cri
        LEFT JOIN categories c ON c.id = cri.category_id
        LEFT JOIN vendors v ON v.id = cri.assigned_vendor_id
        WHERE cri.request_id IN ($ph)
        ORDER BY cri.id ASC
    ");
    $iStmt->execute($reqIds);
    foreach ($iStmt->fetchAll() as $row) {
        $itemsByRequest[$row['request_id']][] = $row;
    }
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Customer: <?= e($customer['name']) ?></h1></div>
                <div class="col-sm-6 text-right">
                    <a href="<?= ADMIN_URL ?>/customers/customers.php" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Customers
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <?php include __DIR__ . '/../includes/flash.php'; ?>

            <div class="card card-maroon-outline mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3"><strong>Name:</strong> <?= e($customer['name']) ?></div>
                        <div class="col-md-3"><strong>Email:</strong> <?= e($customer['email']) ?></div>
                        <div class="col-md-3"><strong>Phone:</strong> <?= e($customer['phone'] ?: '—') ?></div>
                        <div class="col-md-3"><strong>Status:</strong> <?= status_badge($customer['status']) ?></div>
                    </div>
                </div>
            </div>

            <?php if (empty($requests)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle mr-1"></i> This customer has not submitted any wedding feature requests yet.
                </div>
            <?php else: ?>
                <?php foreach ($requests as $req): ?>
                    <?php
                        $items = $itemsByRequest[$req['id']] ?? [];
                        $invoiceUrl = BASE_URL . '/invoice.php?code=' . urlencode($req['request_code']);
                        $fullShareUrl = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $invoiceUrl;
                        $totalProfit = 0.0;
                        foreach ($items as $it) {
                            if ($it['item_status'] !== 'rejected') {
                                $totalProfit += (float)$it['commission_amount'];
                            }
                        }
                    ?>
                    <div class="card card-outline card-primary mb-4">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-file-invoice text-primary mr-1"></i>
                                Request <strong><?= e($req['request_code']) ?></strong>
                                &nbsp;<?= status_badge($req['status']) ?>
                            </h3>
                            <div class="card-tools">
                                <a href="<?= e($invoiceUrl) ?>" target="_blank" class="btn btn-sm btn-danger">
                                    <i class="fas fa-file-pdf mr-1"></i> Download / Print Invoice
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="copyLink('<?= e($fullShareUrl) ?>')">
                                    <i class="fas fa-share-alt mr-1"></i> Share Link
                                </button>
                                <a href="https://wa.me/?text=<?= urlencode('WedEase Wedding Invoice (' . $req['request_code'] . '): ' . $fullShareUrl) ?>" target="_blank" class="btn btn-sm btn-success">
                                    <i class="fab fa-whatsapp"></i> WhatsApp
                                </a>
                            </div>
                        </div>

                        <form method="post">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="assign_items">
                            <input type="hidden" name="request_id" value="<?= (int)$req['id'] ?>">

                            <div class="card-body">
                                <div class="row mb-3 p-2 bg-light rounded small">
                                    <div class="col-md-2"><strong>Wedding Date:</strong><br><?= date('d M Y', strtotime($req['wedding_date'])) ?></div>
                                    <div class="col-md-2"><strong>Location / City:</strong><br><span class="badge badge-info"><?= e($req['city']) ?></span></div>
                                    <div class="col-md-3">
                                        <strong>Customer Budget Range:</strong><br>
                                        <span class="text-success font-weight-bold">
                                            <?= format_currency($req['min_budget'] ?? 0) ?> – <?= format_currency($req['max_budget'] ?? 0) ?>
                                        </span>
                                    </div>
                                    <div class="col-md-2"><strong>Guests:</strong><br><?= (int)$req['guest_count'] ?></div>
                                    <div class="col-md-3"><strong>Notes:</strong><br><?= e($req['notes'] ?: '—') ?></div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Selected Feature</th>
                                                <th>Base Price</th>
                                                <th>Assign Approved Vendor <small class="text-muted">(Nearest &amp; In-Budget first)</small></th>
                                                <th width="130">Price (₹)</th>
                                                <th width="120">Commission</th>
                                                <th width="110">Vendor Reply</th>
                                                <th width="130">Item Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($items as $it): ?>
                                                <?php
                                                    // Sort approved vendors: nearest city + within budget + category match first
                                                    $sortedVendors = $approvedVendors;
                                                    usort($sortedVendors, function ($a, $b) use ($req, $it) {
                                                        $scoreA = (strcasecmp($a['city'], $req['city']) === 0 ? 4 : 0)
                                                                + ((int)$a['category_id'] === (int)$it['category_id'] ? 2 : 0)
                                                                + (($req['max_budget'] > 0 && $a['starting_price'] <= $req['max_budget']) ? 1 : 0);
                                                        $scoreB = (strcasecmp($b['city'], $req['city']) === 0 ? 4 : 0)
                                                                + ((int)$b['category_id'] === (int)$it['category_id'] ? 2 : 0)
                                                                + (($req['max_budget'] > 0 && $b['starting_price'] <= $req['max_budget']) ? 1 : 0);
                                                        return $scoreB <=> $scoreA;
                                                    });
                                                ?>
                                                <tr>
                                                    <td>
                                                        <strong><?= e($it['feature_name']) ?></strong><br>
                                                        <small class="text-muted"><?= e($it['category_name'] ?? 'Wedding') ?></small>
                                                    </td>
                                                    <td><?= format_currency($it['customer_price']) ?></td>
                                                    <td>
                                                        <select name="vendor_id[<?= (int)$it['id'] ?>]" class="form-control form-control-sm">
                                                            <option value="">-- Select Approved Vendor --</option>
                                                            <?php foreach ($sortedVendors as $av): ?>
                                                                <?php
                                                                    $selected = ((int)$it['assigned_vendor_id'] === (int)$av['id']) ? 'selected' : '';
                                                                    $tags = [];
                                                                    if (strcasecmp($av['city'], $req['city']) === 0) $tags[] = 'Nearest';
                                                                    if ($req['max_budget'] > 0 && (float)$av['starting_price'] <= (float)$req['max_budget']) $tags[] = 'In Budget';
                                                                    if ((int)$av['category_id'] === (int)$it['category_id']) $tags[] = '★';
                                                                    $tagStr = $tags ? ' [' . implode(', ', $tags) . ']' : '';
                                                                ?>
                                                                <option value="<?= (int)$av['id'] ?>" <?= $selected ?>>
                                                                    <?= e($av['business_name']) ?> (<?= e($av['city']) ?> - ₹<?= number_format((float)$av['starting_price'], 0) ?>, <?= number_format((float)$av['commission_percent'], 0) ?>% comm)<?= $tagStr ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <input type="number" step="0.01" min="0"
                                                               name="assigned_price[<?= (int)$it['id'] ?>]"
                                                               class="form-control form-control-sm"
                                                               value="<?= e($it['assigned_price'] !== null ? $it['assigned_price'] : $it['customer_price']) ?>">
                                                    </td>
                                                    <td>
                                                        <?php if ((float)$it['commission_amount'] > 0): ?>
                                                            <strong class="text-success"><?= format_currency($it['commission_amount']) ?></strong><br>
                                                            <small class="text-muted">(<?= number_format((float)$it['commission_percent'], 1) ?>%)</small>
                                                        <?php else: ?>
                                                            <span class="text-muted">—</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= status_badge($it['vendor_response'] ?? 'pending') ?></td>
                                                    <td>
                                                        <select name="item_status[<?= (int)$it['id'] ?>]" class="form-control form-control-sm">
                                                            <option value="pending" <?= $it['item_status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                                            <option value="approved" <?= $it['item_status'] === 'approved' ? 'selected' : '' ?>>Approved</option>
                                                            <option value="assigned" <?= $it['item_status'] === 'assigned' ? 'selected' : '' ?>>Assigned</option>
                                                            <option value="rejected" <?= $it['item_status'] === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                                        </select>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="card-footer d-flex justify-content-between align-items-center">
                                <div class="form-inline">
                                    <label class="mr-2 font-weight-bold">Overall Status:</label>
                                    <select name="request_status" class="form-control form-control-sm">
                                        <option value="pending" <?= $req['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="approved" <?= $req['status'] === 'approved' ? 'selected' : '' ?>>Approved</option>
                                        <option value="assigned" <?= $req['status'] === 'assigned' ? 'selected' : '' ?>>Assigned</option>
                                        <option value="completed" <?= $req['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                                    </select>
                                </div>
                                <div>
                                    <span class="mr-3 h6 font-weight-bold text-success">Platform Profit: <?= format_currency($totalProfit) ?></span>
                                    <span class="mr-3 h5 font-weight-bold">Total: <span class="text-danger"><?= format_currency($req['total_price']) ?></span></span>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save mr-1"></i> Save &amp; Calculate Profit
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
<script>
function copyLink(url) {
    navigator.clipboard.writeText(url).then(() => {
        alert('Invoice link copied:\n' + url);
    });
}
</script>
