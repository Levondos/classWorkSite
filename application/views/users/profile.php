<section class="container">
    <div class="login profile-card">
        <table>
            <tr>
                <td><h2>Уникальный идентификатор</h2></td>
                <td><?php echo htmlspecialchars($data['id'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <tr>
                <td><h2>Логин</h2></td>
                <td><?php echo htmlspecialchars($data['login'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <tr>
                <td><h2>Пароль</h2></td>
                <td>********</td>
            </tr>
            <tr>
                <td><h2>Фамилия, имя</h2></td>
                <td><?php echo htmlspecialchars($data['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
        </table>
    </div>

    <div class="login-help">
        <a href="/search">Перейти к поиску документов</a> | 
        <a href="/users/logout">Выйти</a>
    </div>
</section>
<link rel="stylesheet" href="/css/style.css">
