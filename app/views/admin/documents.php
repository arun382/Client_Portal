<main class="container">
    <h1 class="page-title">Documents</h1>
    <div class="row">
        <form class="col s12 m5" method="post" enctype="multipart/form-data" action="<?= e(url('admin/documents/upload')) ?>">
            <div class="card portal-card"><div class="card-content">
                <span class="card-title">Upload Document</span>
                <p class="helper-copy">PDF, JPG, PNG, or DOCX. Maximum size 5MB. Leave client blank to broadcast to all clients.</p>
                <?= csrf_field() ?>
                <div class="input-field"><input id="title" name="title" required><label for="title">Title</label></div>
                <div class="input-field"><select name="client_user_id"><option value="0" selected>All clients</option><?php foreach ($clients as $client): ?><option value="<?= (int) $client['id'] ?>"><?= e($client['name']) ?></option><?php endforeach; ?></select><label>Visible To</label></div>
                <div class="file-field input-field"><div class="btn blue-grey darken-3"><span>File</span><input type="file" name="document" required accept=".pdf,.jpg,.jpeg,.png,.docx"></div><div class="file-path-wrapper"><input class="file-path validate" type="text"></div></div>
                <button class="btn blue-grey darken-3" type="submit"><i class="material-icons left">upload_file</i>Upload</button>
            </div></div>
        </form>
        <div class="col s12 m7">
            <div class="card portal-card"><div class="card-content">
                <span class="card-title">Uploaded Documents</span>
                <div class="table-wrap"><table class="striped responsive-table">
                    <thead><tr><th>Title</th><th>Visible To</th><th>File</th><th>Size</th></tr></thead>
                    <tbody><?php foreach ($documents as $doc): ?><tr><td><?= e($doc['title']) ?></td><td><?= e($doc['client_name'] ?? 'All clients') ?></td><td><a href="<?= e(url('documents/download') . '&id=' . (int) $doc['id']) ?>"><?= e($doc['original_filename']) ?></a></td><td><?= e((string) round(((int) $doc['size_bytes']) / 1024, 1)) ?> KB</td></tr><?php endforeach; ?></tbody>
                </table></div>
            </div></div>
        </div>
    </div>
</main>

