<nav class="blue-grey darken-4">
    <div class="nav-wrapper container">
        <a href="<?= e(url(is_logged_in() ? 'dashboard' : 'login')) ?>" class="brand-logo"><?= e(APP_NAME) ?></a>
        <?php if (is_logged_in()): ?>
            <a href="#" data-target="mobile-nav" class="sidenav-trigger"><i class="material-icons">menu</i></a>
            <ul class="right hide-on-med-and-down">
                <li><a href="<?= e(url('dashboard')) ?>">Dashboard</a></li>
                <?php if (current_role() === 'admin'): ?>
                    <li><a href="<?= e(url('admin/clients')) ?>">Clients</a></li>
                    <li><a href="<?= e(url('admin/invoices')) ?>">Invoices</a></li>
                    <li><a href="<?= e(url('admin/documents')) ?>">Documents</a></li>
                    <li><a href="<?= e(url('admin/messages')) ?>">Messages</a></li>
                <?php else: ?>
                    <li><a href="<?= e(url('client/invoices')) ?>">Invoices</a></li>
                    <li><a href="<?= e(url('client/documents')) ?>">Documents</a></li>
                    <li><a href="<?= e(url('client/messages')) ?>">Messages</a></li>
                <?php endif; ?>
                <li><a href="<?= e(url('logout')) ?>">Logout</a></li>
            </ul>
        <?php endif; ?>
    </div>
</nav>

<?php if (is_logged_in()): ?>
<ul class="sidenav" id="mobile-nav">
    <li><a href="<?= e(url('dashboard')) ?>">Dashboard</a></li>
    <?php if (current_role() === 'admin'): ?>
        <li><a href="<?= e(url('admin/clients')) ?>">Clients</a></li>
        <li><a href="<?= e(url('admin/invoices')) ?>">Invoices</a></li>
        <li><a href="<?= e(url('admin/documents')) ?>">Documents</a></li>
        <li><a href="<?= e(url('admin/messages')) ?>">Messages</a></li>
    <?php else: ?>
        <li><a href="<?= e(url('client/invoices')) ?>">Invoices</a></li>
        <li><a href="<?= e(url('client/documents')) ?>">Documents</a></li>
        <li><a href="<?= e(url('client/messages')) ?>">Messages</a></li>
    <?php endif; ?>
    <li><a href="<?= e(url('logout')) ?>">Logout</a></li>
</ul>
<?php endif; ?>

