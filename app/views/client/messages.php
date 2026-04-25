<main class="container">
    <h1 class="page-title">Messages</h1>
    <?php foreach ($messages as $message): ?>
        <div class="card portal-card">
            <div class="card-content">
                <span class="card-title"><?= e($message['subject']) ?></span>
                <p><?= nl2br(e($message['body'])) ?></p>
                <p class="helper-copy"><?= e($message['created_at']) ?></p>
            </div>
        </div>
    <?php endforeach; ?>
</main>

