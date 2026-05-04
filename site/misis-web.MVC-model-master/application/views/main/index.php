<section class="container">
    <div class="login">
        <h1>Войти в личный кабинет</h1>
        <form method="post" action="/users/login">
            <p><input type="text" name="login" value="<?php echo htmlspecialchars($_COOKIE['invalidLogin'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Логин" pattern="^[a-zA-Z]{5,20}$" onfocus="document.getElementById('loginHint').innerHTML='Логин должен быть из латинских букв, длиной от 5 до 20 символов!'" onblur="document.getElementById('loginHint').innerHTML=''" required></p>
            <p id="loginHint"></p>
            <p><input type="password" name="password" value="" placeholder="Пароль" pattern="^[a-zA-Z]{5,20}$" onfocus="document.getElementById('passwordHint').innerHTML='Пароль должен быть из латинских букв, длиной от 5 до 20 символов!'" onblur="document.getElementById('passwordHint').innerHTML=''" required></p>
            <p id="passwordHint"></p>
            <?php if (isset($_COOKIE['invalidLogin'])) { ?>
                <div class="error">Неправильный логин или пароль. Пожалуйста, проверьте введённые данные.</div>
            <?php } ?>
            <p class="submit"><input type="submit" name="commit" value="Войти"></p>
        </form>
    </div>

    <div class="login-help">
        <a href="/users/register">Зарегистрироваться</a>
    </div>
</section>
<link rel="stylesheet" href="/css/style.css">
