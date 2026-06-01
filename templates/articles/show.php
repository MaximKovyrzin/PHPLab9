<?php include __DIR__ . '/../header.php'; ?>

<h1><?= htmlspecialchars($article['name']) ?></h1>

<p>
    <strong>Автор:</strong>
    <?= htmlspecialchars($author['nickname']) ?>
</p>

<p><?= htmlspecialchars($article['text']) ?></p>

<?php include __DIR__ . '/../footer.php'; ?>