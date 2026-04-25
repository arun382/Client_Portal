<main class="container">
    <h1 class="page-title">Messages</h1>
    <div class="row">
        <form class="col s12 m5" method="post" action="<?= e(url('admin/messages/send')) ?>">
            <div class="card portal-card"><div class="card-content">
                <span class="card-title">Send Notice</span>
                <?= csrf_field() ?>
                <div class="input-field"><select name="to_user_id"><option value="0" selected>All clients</option><?php foreach ($clients as $client): ?><option value="<?= (int) $client['id'] ?>"><?= e($client['name']) ?></option><?php endforeach; ?></select><label>Recipient</label></div>
                <div class="input-field"><input id="subject" name="subject" required><label for="subject">Subject</label></div>
                <div class="input-field"><textarea id="body" name="body" class="materialize-textarea" required></textarea><label for="body">Message</label></div>
                <button class="btn blue-grey darken-3" type="submit"><i class="material-icons left">send</i>Send</button>
            </div></div>
        </form>
        <div class="col s12 m7">
            <div class="card portal-card"><div class="card-content">
                <span class="card-title">Sent Messages</span>
                <div class="table-wrap"><table class="striped responsive-table">
                    <thead><tr><th>Subject</th><th>To</th><th>Created</th></tr></thead>
                    <tbody><?php foreach ($messages as $message): ?><tr><td><?= e($message['subject']) ?></td><td><?= e($message['to_name'] ?? 'All clients') ?></td><td><?= e($message['created_at']) ?></td></tr><?php endforeach; ?></tbody>
                </table></div>
            </div></div>
        </div>
    </div>
</main>

