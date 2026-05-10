<h1>Полнотекстовый поиск по документам</h1>

<form action="/search" method="GET">
    <input type="text" name="q" value="<?= htmlspecialchars($data['query'] ?? '') ?>" placeholder="Что ищем?" style="width: 300px; padding: 10px;">
    <button type="submit" style="padding: 10px;">Найти</button>
</form>

<hr>

<?php if (isset($data['results'])): ?>
    <?php if (empty($data['results'])): ?>
        <p>Ничего не найдено по запросу "<?= htmlspecialchars($data['query']) ?>"</p>
    <?php else: ?>
        <p>Результаты поиска:</p>
        <?php foreach ($data['results'] as $row): ?>
            <div style="margin-bottom: 20px; border-bottom: 1px solid #ccc;">
                <h3><?= htmlspecialchars($row['title']) ?></h3>
                <p><?= $row['content'] // Здесь не экранируем, так как ts_headline добавил <b> ?> </p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
<?php endif; ?>