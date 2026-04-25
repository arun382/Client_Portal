<main class="container">
    <h1 class="page-title">Clients</h1>
    <div class="row">
        <form class="col s12 m5" method="post" action="<?= e(url('admin/clients/create')) ?>">
            <div class="card portal-card"><div class="card-content">
                <span class="card-title">Create Client</span>
                <?= csrf_field() ?>
                <div class="input-field"><input id="name" name="name" required><label for="name">Name</label></div>
                <div class="input-field"><input id="email" type="email" name="email" required><label for="email">Email</label></div>
                <div class="input-field"><input id="password" type="password" name="password" minlength="8" required><label for="password">Temporary Password</label></div>
                <button class="btn blue-grey darken-3" type="submit"><i class="material-icons left">person_add</i>Create</button>
            </div></div>
        </form>
        <div class="col s12 m7">
            <div class="card portal-card"><div class="card-content">
                <span class="card-title">Client Users</span>
                <div class="table-wrap"><table class="striped responsive-table">
                    <thead><tr><th>Name</th><th>Email</th><th>Status</th><th>Created</th></tr></thead>
                    <tbody>
                    <?php foreach ($clients as $client): ?>
                        <tr><td><?= e($client['name']) ?></td><td><?= e($client['email']) ?></td><td><?= $client['is_active'] ? 'Active' : 'Inactive' ?></td><td><?= e($client['created_at']) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table></div>
            </div></div>
        </div>
    </div>
</main>

