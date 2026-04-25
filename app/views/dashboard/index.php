<main class="container">
    <h1 class="page-title">Dashboard</h1>
    <p class="helper-copy">Signed in as <?= e($_SESSION['name'] ?? '') ?> for <?= e($tenant['name'] ?? 'your tenant') ?>.</p>
    <div class="row">
        <?php if (current_role() === 'admin'): ?>
            <?php $cards = [
                ['Clients', 'Manage client users', 'admin/clients', 'group'],
                ['Invoices', 'Create and review invoices', 'admin/invoices', 'receipt'],
                ['Documents', 'Upload shared or private files', 'admin/documents', 'folder'],
                ['Messages', 'Send notices to clients', 'admin/messages', 'message'],
            ]; ?>
        <?php else: ?>
            <?php $cards = [
                ['Invoices', 'View your invoices', 'client/invoices', 'receipt'],
                ['Documents', 'Download your documents', 'client/documents', 'folder'],
                ['Messages', 'Read notices and messages', 'client/messages', 'message'],
            ]; ?>
        <?php endif; ?>

        <?php foreach ($cards as $card): ?>
            <div class="col s12 m6 l3">
                <div class="card portal-card">
                    <div class="card-content">
                        <i class="material-icons medium blue-grey-text text-darken-2"><?= e($card[3]) ?></i>
                        <span class="card-title"><?= e($card[0]) ?></span>
                        <p><?= e($card[1]) ?></p>
                    </div>
                    <div class="card-action">
                        <a href="<?= e(url($card[2])) ?>">Open</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

