<main class="container">
    <h1 class="page-title">My Documents</h1>
    <div class="card portal-card"><div class="card-content">
        <div class="table-wrap"><table class="striped responsive-table">
            <thead><tr><th>Title</th><th>File</th><th>Size</th><th>Created</th></tr></thead>
            <tbody><?php foreach ($documents as $doc): ?><tr><td><?= e($doc['title']) ?></td><td><a href="<?= e(url('documents/download') . '&id=' . (int) $doc['id']) ?>"><?= e($doc['original_filename']) ?></a></td><td><?= e((string) round(((int) $doc['size_bytes']) / 1024, 1)) ?> KB</td><td><?= e($doc['created_at']) ?></td></tr><?php endforeach; ?></tbody>
        </table></div>
    </div></div>
</main>

