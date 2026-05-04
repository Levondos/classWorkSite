<section class="container">
    <div class="login">
        <h1>Регистрация</h1>
        <form method="post" action="/users/register">
            <p><input type="text" name="login" value="<?php echo htmlspecialchars($_COOKIE['Login'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Логин" pattern="^[a-zA-Z]{5,20}$" onfocus="document.getElementById('loginHint').innerHTML='Логин должен быть из латинских букв, длиной от 5 до 20 символов!'; document.getElementById('loginError').innerHTML='';" onblur="document.getElementById('loginHint').innerHTML=''; document.getElementById('loginError').innerHTML='';" required></p>
            <?php if (isset($_COOKIE['LoginNotEmpty'])) { ?>
                <div class="error" id="loginError">Пользователь с данным логином уже существует. Попробуйте другой логин.</div>
            <?php } else { ?>
                <div id="loginError"></div>
            <?php } ?>
            <p id="loginHint"></p>
            <p><input type="password" name="password" value="" placeholder="Пароль" pattern="^[a-zA-Z]{5,20}$" onfocus="document.getElementById('passwordHint').innerHTML='Пароль должен быть из латинских букв, длиной от 5 до 20 символов!';" onblur="document.getElementById('passwordHint').innerHTML='';" required></p>
            <p id="passwordHint"></p>
            <p><input type="text" name="name" value="<?php echo htmlspecialchars($_COOKIE['Name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Ваше имя" pattern="^[a-zA-Z ]{2,40}$" onfocus="document.getElementById('nameHint').innerHTML='Имя допускает латинские буквы и пробелы, длина от 2 до 40 символов!';" onblur="document.getElementById('nameHint').innerHTML='';" required></p>
            <p id="nameHint"></p>
            <?php if (isset($_COOKIE['Equals'])) { ?>
                <div class="error">Логин и пароль не могут быть одинаковыми.</div>
            <?php } ?>
            <p class="submit"><input type="submit" name="commit" value="Зарегистрироваться"></p>
        </form>
    </div>

    <div class="login-help">
        <a href="/">Вернуться на главную</a>
    </div>
</section>
<link rel="stylesheet" href="/css/style.css">
