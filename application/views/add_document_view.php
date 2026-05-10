<section class="container">
    <div class="login profile-card">
        <h2>Добавить новый документ</h2>

        <?php if (isset($data['error'])): ?>
            <p style="color: red;"><?= $data['error'] ?></p>
        <?php endif; ?>

        <form action="/search/add" method="POST" style="margin-top: 20px; text-align: left;">
            <label>Заголовок:</label>
            <input type="text" name="title" required 
                   style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">

            <label>Текст документа:</label>
            <textarea name="content" required rows="10" 
                      style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; font-family: sans-serif;"></textarea>
            
            <div class="login-submit">
                <input type="submit" value="Сохранить документ" style="width: 100%;">
            </div>
        </form>
    </div>

    <div class="login-help">
        <a href="/">Вернуться на главную</a>
    </div>
</section>
<link rel="stylesheet" href="/css/style.css">