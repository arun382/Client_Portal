<main class="container">
    <h1 class="page-title">My Invoices</h1>
    <div class="card portal-card"><div class="card-content">
        <div class="table-wrap"><table class="striped responsive-table">
            <thead><tr><th>No</th><th>Amount</th><th>Status</th><th>Due</th><th>Notes</th></tr></thead>
            <tbody><?php foreach ($invoices as $invoice): ?><tr><td><?= e($invoice['invoice_no']) ?></td><td><?= e($invoice['currency']) ?> <?= e(number_format((float) $invoice['amount'], 2)) ?></td><td><span class="badge-status status-<?= e($invoice['status']) ?>"><?= e($invoice['status']) ?></span></td><td><?= e($invoice['due_date']) ?></td><td><?= e($invoice['notes']) ?></td></tr><?php endforeach; ?></tbody>
        </table></div>
    </div></div>
</main>

