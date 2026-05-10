<section class="container">
    <div class="login profile-card">
        <h2>Поиск по документам</h2>
        
        <form action="/search" method="GET" style="margin-top: 20px;">
            <input type="text" name="q" 
                   value="<?= htmlspecialchars($data['query'] ?? '', ENT_QUOTES, 'UTF-8') ?>" 
                   placeholder="Введите запрос (например: C++ или пицца)" 
                   style="width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">
            
            <div class="login-submit">
                <input type="submit" value="Найти" style="width: 100%;">
            </div>
        </form>

        <?php if (isset($data['results'])): ?>
            <div style="margin-top: 30px;">
                <?php if (empty($data['results'])): ?>
                    <p>Ничего не найдено по запросу "<?= htmlspecialchars($data['query']) ?>"</p>
                <?php else: ?>
                    <p style="font-weight: bold;">Найдено совпадений: <?= count($data['results']) ?></p>
                    
                    <?php foreach ($data['results'] as $row): ?>
                        <div class="search-result-item">
                            <h3><?= htmlspecialchars($row['title']) ?></h3>
                            <p><?= $row['content'] // Здесь выводятся <b> из PostgreSQL ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="login-help">
        <a href="/">Вернуться на главную</a>
    </div>
</section>
<link rel="stylesheet" href="/css/style.css">