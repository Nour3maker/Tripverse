<?php
if (!isset($trips)) {
    session_start();
    require_once __DIR__ . '/../../core/Database.php';
    require_once __DIR__ . '/../models/RefundModel.php';
    require_once __DIR__ . '/../controllers/RefundController.php';
    (new RefundController())->index();
    exit;
}
// require_once __DIR__ . '/../layout/header.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Refund Reconciliation — TripVerse</title>
    <style>
        /* ── Reset & Base ─────────────────────────────── */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --brand: #4f46e5;
            --brand-light: #eef2ff;
            --brand-dark: #3730a3;
            --success: #059669;
            --success-bg: #ecfdf5;
            --error: #dc2626;
            --error-bg: #fef2f2;
            --warn: #d97706;
            --warn-bg: #fffbeb;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
            --card: #ffffff;
            --bg: #f8fafc;
            --radius: 12px;
            --shadow: 0 1px 3px rgba(0, 0, 0, .08), 0 4px 16px rgba(0, 0, 0, .06);
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* ── Layout ──────────────────────────────────── */
        .page-wrapper {
            max-width: 1100px;
            margin: 0 auto;
            padding: 2rem 1.5rem 4rem;
        }

        /* ── Page Header ─────────────────────────────── */
        .page-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .page-header-icon {
            width: 52px;
            height: 52px;
            background: var(--brand-light);
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .page-header h1 {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--text);
        }

        .page-header p {
            color: var(--muted);
            font-size: .9rem;
            margin-top: .15rem;
        }

        /* ── Alerts ──────────────────────────────────── */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: .75rem;
            padding: 1rem 1.25rem;
            border-radius: var(--radius);
            margin-bottom: 1.5rem;
            font-size: .925rem;
            line-height: 1.5;
        }

        .alert-icon {
            font-size: 1.2rem;
            flex-shrink: 0;
            margin-top: .05rem;
        }

        .alert-success {
            background: var(--success-bg);
            color: var(--success);
            border: 1px solid #a7f3d0;
        }

        .alert-error {
            background: var(--error-bg);
            color: var(--error);
            border: 1px solid #fecaca;
        }

        /* ── Trip Selector ───────────────────────────── */
        .trip-selector-bar {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.25rem 1.5rem;
            margin-bottom: 1.75rem;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .trip-selector-bar label {
            font-weight: 600;
            font-size: .9rem;
            color: var(--muted);
            white-space: nowrap;
        }

        .trip-selector-bar select {
            flex: 1;
            min-width: 220px;
            padding: .55rem .9rem;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: .95rem;
            color: var(--text);
            background: var(--bg);
            cursor: pointer;
            outline: none;
            transition: border-color .2s;
        }

        .trip-selector-bar select:focus {
            border-color: var(--brand);
        }

        .btn-switch {
            padding: .55rem 1.2rem;
            background: var(--brand);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: .9rem;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s;
        }

        .btn-switch:hover {
            background: var(--brand-dark);
        }

        /* ── Grid ────────────────────────────────────── */
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        @media (max-width: 768px) {
            .grid-2 {
                grid-template-columns: 1fr;
            }
        }

        /* ── Card ────────────────────────────────────── */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .card-header {
            padding: 1.1rem 1.5rem;
            border-bottom: 1px solid var(--border);
            background: #fafafa;
            display: flex;
            align-items: center;
            gap: .6rem;
        }

        .card-header h2 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text);
        }

        .card-header .badge {
            font-size: .72rem;
            font-weight: 700;
            padding: .2rem .55rem;
            border-radius: 20px;
            background: var(--brand-light);
            color: var(--brand);
        }

        .card-body {
            padding: 1.5rem;
        }

        /* ── Form ────────────────────────────────────── */
        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-group label {
            display: block;
            font-size: .85rem;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: .4rem;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .form-control {
            width: 100%;
            padding: .6rem .9rem;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: .95rem;
            color: var(--text);
            background: var(--bg);
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }

        .form-control:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, .12);
        }

        .form-hint {
            font-size: .78rem;
            color: var(--muted);
            margin-top: .35rem;
        }

        .radio-group {
            display: flex;
            gap: .75rem;
            flex-wrap: wrap;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: .45rem;
            padding: .5rem .9rem;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            cursor: pointer;
            font-size: .9rem;
            transition: all .2s;
            background: var(--bg);
        }

        .radio-option input[type=radio] {
            accent-color: var(--brand);
        }

        .radio-option:has(input:checked) {
            border-color: var(--brand);
            background: var(--brand-light);
            color: var(--brand);
            font-weight: 600;
        }

        #custom-splits-section {
            margin-top: 1rem;
        }

        .split-table {
            width: 100%;
            border-collapse: collapse;
            font-size: .875rem;
        }

        .split-table th {
            text-align: left;
            padding: .5rem .75rem;
            background: var(--brand-light);
            color: var(--brand);
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .split-table td {
            padding: .5rem .75rem;
            border-bottom: 1px solid var(--border);
        }

        .split-table tr:last-child td {
            border-bottom: none;
        }

        .split-input {
            width: 100%;
            padding: .35rem .6rem;
            border: 1.5px solid var(--border);
            border-radius: 6px;
            font-size: .875rem;
            outline: none;
        }

        .split-input:focus {
            border-color: var(--brand);
        }

        .btn-submit {
            width: 100%;
            padding: .8rem 1.5rem;
            background: var(--brand);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s, transform .15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            margin-top: 1.5rem;
        }

        .btn-submit:hover {
            background: var(--brand-dark);
            transform: translateY(-1px);
        }

        /* ── Expenses Table ──────────────────────────── */
        .expenses-table-wrap {
            overflow-x: auto;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: .875rem;
        }

        .data-table thead th {
            padding: .65rem 1rem;
            background: var(--brand-light);
            color: var(--brand);
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            text-align: left;
        }

        .data-table tbody td {
            padding: .7rem 1rem;
            border-bottom: 1px solid var(--border);
            color: var(--text);
        }

        .data-table tbody tr:last-child td {
            border-bottom: none;
        }

        .data-table tbody tr:hover {
            background: #f8fafc;
        }

        .category-badge {
            display: inline-block;
            padding: .2rem .55rem;
            border-radius: 20px;
            font-size: .72rem;
            font-weight: 700;
            text-transform: capitalize;
        }

        .cat-food {
            background: #fef3c7;
            color: #b45309;
        }

        .cat-transport {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .cat-other {
            background: #f1f5f9;
            color: #475569;
        }

        /* ── Refund History ──────────────────────────── */
        .refund-item {
            padding: 1rem 1.25rem;
            border: 1px solid var(--border);
            border-radius: 10px;
            margin-bottom: .85rem;
            background: var(--bg);
            transition: box-shadow .2s;
        }

        .refund-item:hover {
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        }

        .refund-item:last-child {
            margin-bottom: 0;
        }

        .refund-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: .4rem;
        }

        .refund-amount {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--success);
        }

        .distributed-pill {
            font-size: .72rem;
            font-weight: 700;
            padding: .2rem .6rem;
            border-radius: 20px;
        }

        .pill-yes {
            background: var(--success-bg);
            color: var(--success);
        }

        .pill-no {
            background: var(--warn-bg);
            color: var(--warn);
        }

        .refund-splits {
            font-size: .82rem;
            color: var(--muted);
        }

        .empty-state {
            text-align: center;
            padding: 2.5rem 1rem;
            color: var(--muted);
        }

        .empty-state .empty-icon {
            font-size: 2.5rem;
            margin-bottom: .5rem;
        }

        .section-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--text);
            margin: 2rem 0 1rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
            margin-left: .5rem;
        }
    </style>
</head>

<body>

    <div class="page-wrapper">

        <!-- ── Page Header ──────────────────────────────── -->
        <div class="page-header">
            <div class="page-header-icon">💸</div>
            <div>
                <h1>Refund Reconciliation</h1>
                <!-- <p>UC-16 · Log a refund for a cancelled booking and redistribute it among trip members.</p> -->
            </div>
        </div>

        <!-- ── Alerts ───────────────────────────────────── -->
        <?php if ($successMsg): ?>
            <div class="alert alert-success">
                <span class="alert-icon">✅</span>
                <div><?= htmlspecialchars($successMsg) ?></div>
            </div>
        <?php endif; ?>
        <?php if ($errorMsg): ?>
            <div class="alert alert-error">
                <span class="alert-icon">⚠️</span>
                <div><?= htmlspecialchars($errorMsg) ?></div>
            </div>
        <?php endif; ?>

        <!-- ── No trips fallback ─────────────────────────── -->
        <?php if (empty($trips)): ?>
            <div class="card">
                <div class="card-body empty-state">
                    <div class="empty-icon">🗺️</div>
                    <p>You have no trips where you are the organiser.</p>
                </div>
            </div>
        <?php else: ?>

            <!-- ── Trip Selector ─────────────────────────────── -->
            <form method="GET" action="">
                <div class="trip-selector-bar">
                    <label for="trip_id">Select Trip</label>
                    <select name="trip_id" id="trip_id">
                        <?php foreach ($trips as $t): ?>
                            <option value="<?= $t['id'] ?>" <?= $t['id'] == $selectedTripId ? 'selected' : '' ?>>
                                <?= htmlspecialchars($t['trip_name']) ?> — <?= htmlspecialchars($t['destination']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn-switch">Switch Trip</button>
                </div>
            </form>

            <!-- ── Main Grid ─────────────────────────────────── -->
            <div class="grid-2">

                <!-- LEFT: Refund Form -->
                <div class="card">
                    <div class="card-header">
                        <span>📋</span>
                        <h2>Log a Refund</h2>
                    </div>
                    <div class="card-body">

                        <?php if (empty($expenses)): ?>
                            <div class="empty-state">
                                <div class="empty-icon">🧾</div>
                                <p>No expenses logged for this trip yet.</p>
                            </div>
                        <?php else: ?>

                            <form method="POST" action="" id="refundForm">
                                <input type="hidden" name="trip_id" value="<?= $selectedTripId ?>">
                                <input type="hidden" name="submit_refund" value="1">

                                <!-- Expense selector -->
                                <div class="form-group">
                                    <label for="expense_id">Original Expense</label>
                                    <select name="expense_id" id="expense_id" class="form-control" required>
                                        <option value="">— Choose an expense —</option>
                                        <?php foreach ($expenses as $e): ?>
                                            <option value="<?= $e['expense_id'] ?>" data-max="<?= $e['amount'] ?>"
                                                <?= (isset($_POST['expense_id']) && $_POST['expense_id'] == $e['expense_id']) ? 'selected' : '' ?>>
                                                #<?= $e['expense_id'] ?> —
                                                <?= ucfirst($e['category']) ?> —
                                                $<?= number_format($e['amount'], 2) ?>
                                                (paid by <?= htmlspecialchars($e['paid_by_name']) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <p class="form-hint" id="expense-hint"></p>
                                </div>

                                <!-- Refund amount -->
                                <div class="form-group">
                                    <label for="refund_amount">Refund Amount ($)</label>
                                    <input type="number" name="refund_amount" id="refund_amount" class="form-control"
                                        step="0.01" min="0.01" value="<?= htmlspecialchars($_POST['refund_amount'] ?? '') ?>"
                                        placeholder="0.00" required />
                                    <p class="form-hint">Must not exceed the original expense amount.</p>
                                </div>

                                <!-- Split type -->
                                <div class="form-group">
                                    <label>Distribution Method</label>
                                    <div class="radio-group">
                                        <label class="radio-option">
                                            <input type="radio" name="split_type" value="equal" <?= (!isset($_POST['split_type']) || $_POST['split_type'] === 'equal') ? 'checked' : '' ?>
                                                onchange="toggleCustomSplits(false)">
                                            ⚖️ Split Equally
                                        </label>
                                        <label class="radio-option">
                                            <input type="radio" name="split_type" value="custom" <?= (isset($_POST['split_type']) && $_POST['split_type'] === 'custom') ? 'checked' : '' ?>
                                                onchange="toggleCustomSplits(true)">
                                            ✏️ Custom Amounts
                                        </label>
                                    </div>
                                </div>

                                <!-- Custom splits table -->
                                <div id="custom-splits-section"
                                    style="<?= (isset($_POST['split_type']) && $_POST['split_type'] === 'custom') ? '' : 'display:none' ?>">
                                    <table class="split-table">
                                        <thead>
                                            <tr>
                                                <th>Member</th>
                                                <th>Amount ($)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($members as $m): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($m['name']) ?></td>
                                                    <td>
                                                        <input type="number" name="custom_amounts[<?= $m['member_id'] ?>]"
                                                            class="split-input custom-amount" step="0.01" min="0"
                                                            value="<?= htmlspecialchars($_POST['custom_amounts'][$m['member_id']] ?? '0') ?>"
                                                            placeholder="0.00" />
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                    <p class="form-hint" id="split-total-hint" style="margin-top:.5rem"></p>
                                </div>

                                <button type="submit" class="btn-submit">
                                    💸 Record Refund & Distribute
                                </button>
                            </form>

                        <?php endif; ?>
                    </div>
                </div>

                <!-- RIGHT: Refund History -->
                <div class="card">
                    <div class="card-header">
                        <span>🕒</span>
                        <h2>Refund History</h2>
                        <span class="badge"><?= count($refunds) ?></span>
                    </div>
                    <div class="card-body">
                        <?php if (empty($refunds)): ?>
                            <div class="empty-state">
                                <div class="empty-icon">📭</div>
                                <p>No refunds recorded for this trip.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($refunds as $r): ?>
                                <div class="refund-item">
                                    <div class="refund-top">
                                        <span class="refund-amount">+ $<?= number_format($r['amount'], 2) ?></span>
                                        <span class="distributed-pill <?= $r['distributed'] ? 'pill-yes' : 'pill-no' ?>">
                                            <?= $r['distributed'] ? '✓ Distributed' : '⏳ Pending' ?>
                                        </span>
                                    </div>
                                    <div class="refund-splits">
                                        <strong>Refund #<?= $r['refund_id'] ?></strong>
                                        <?php if ($r['splits_summary']): ?>
                                            · <?= htmlspecialchars($r['splits_summary']) ?>
                                        <?php else: ?>
                                            · No splits recorded.
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

            </div><!-- /.grid-2 -->

            <!-- ── Expenses Table ────────────────────────────── -->
            <div class="section-title">🧾 Existing Expenses</div>
            <div class="card">
                <div class="expenses-table-wrap">
                    <?php if (empty($expenses)): ?>
                        <div class="empty-state">
                            <div class="empty-icon">📂</div>
                            <p>No expenses found for this trip.</p>
                        </div>
                    <?php else: ?>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Paid By</th>
                                    <th>Category</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($expenses as $e): ?>
                                    <tr>
                                        <td><?= $e['expense_id'] ?></td>
                                        <td><?= htmlspecialchars($e['paid_by_name']) ?></td>
                                        <td>
                                            <span class="category-badge cat-<?= $e['category'] ?>">
                                                <?= htmlspecialchars($e['category']) ?>
                                            </span>
                                        </td>
                                        <td><strong>$<?= number_format($e['amount'], 2) ?></strong></td>
                                        <td><?= date('M d, Y', strtotime($e['created_at'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>

        <?php endif; // end if trips ?>

    </div><!-- /.page-wrapper -->

    <script>
        const expenseSelect = document.getElementById('expense_id');
        const expenseHint = document.getElementById('expense-hint');
        const refundInput = document.getElementById('refund_amount');

        function updateExpenseHint() {
            const opt = expenseSelect?.options[expenseSelect.selectedIndex];
            const max = opt?.dataset?.max;
            if (max) {
                expenseHint.textContent = `Max refundable: $${parseFloat(max).toFixed(2)}`;
                if (refundInput) refundInput.max = max;
            } else {
                expenseHint.textContent = '';
            }
        }
        expenseSelect?.addEventListener('change', updateExpenseHint);
        updateExpenseHint();

        function toggleCustomSplits(show) {
            const section = document.getElementById('custom-splits-section');
            if (section) section.style.display = show ? 'block' : 'none';
        }

        document.addEventListener('input', function (e) {
            if (!e.target.classList.contains('custom-amount')) return;
            const inputs = document.querySelectorAll('.custom-amount');
            let total = 0;
            inputs.forEach(i => total += parseFloat(i.value || 0));
            const hint = document.getElementById('split-total-hint');
            const refund = parseFloat(refundInput?.value || 0);
            if (hint) {
                hint.textContent = `Total assigned: $${total.toFixed(2)}` + (refund > 0 ? ` / Refund: $${refund.toFixed(2)}` : '');
                hint.style.color = Math.abs(total - refund) < 0.01 ? 'var(--success)' : 'var(--error)';
            }
        });
    </script>