<main class="container">
    <h1 class="page-title">Invoices</h1>
    <div class="row">
        <form class="col s12 m5" method="post" action="<?= e(url('admin/invoices/create')) ?>">
            <div class="card portal-card"><div class="card-content">
                <span class="card-title">Create Invoice</span>
                <?= csrf_field() ?>
                <div class="input-field"><select name="client_user_id" required><option value="" disabled selected>Choose client</option><?php foreach ($clients as $client): ?><option value="<?= (int) $client['id'] ?>"><?= e($client['name']) ?></option><?php endforeach; ?></select><label>Client</label></div>
                <div class="input-field"><input id="invoice_no" name="invoice_no" required><label for="invoice_no">Invoice No</label></div>
                <div class="input-field"><input id="amount" type="number" step="0.01" min="0" name="amount" required><label for="amount">Amount</label></div>
                <div class="input-field"><input id="currency" name="currency" value="USD" maxlength="3" required><label for="currency">Currency</label></div>
                <div class="input-field"><select name="status"><option value="unpaid">Unpaid</option><option value="paid">Paid</option><option value="overdue">Overdue</option></select><label>Status</label></div>
                <div class="input-field"><input id="due_date" type="date" name="due_date" required><label for="due_date">Due Date</label></div>
                <div class="input-field"><textarea id="notes" class="materialize-textarea" name="notes"></textarea><label for="notes">Notes</label></div>
                <button class="btn blue-grey darken-3" type="submit"><i class="material-icons left">add</i>Create</button>
            </div></div>
        </form>
        <div class="col s12 m7">
            <div class="card portal-card"><div class="card-content">
                <span class="card-title">All Invoices</span>
                <div class="table-wrap"><table class="striped responsive-table">
                    <thead><tr><th>No</th><th>Client</th><th>Amount</th><th>Status</th><th>Due</th></tr></thead>
                    <tbody><?php foreach ($invoices as $invoice): ?><tr><td><?= e($invoice['invoice_no']) ?></td><td><?= e($invoice['client_name']) ?></td><td><?= e($invoice['currency']) ?> <?= e(number_format((float) $invoice['amount'], 2)) ?></td><td><span class="badge-status status-<?= e($invoice['status']) ?>"><?= e($invoice['status']) ?></span></td><td><?= e($invoice['due_date']) ?></td></tr><?php endforeach; ?></tbody>
                </table></div>
            </div></div>
        </div>
    </div>
</main>

