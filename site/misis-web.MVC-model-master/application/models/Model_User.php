<?php

class Model_User extends Model {
    public static function login(): void {
        if (self::getLogin() !== 'guest') {
            Route::Profile();
        }

        $login = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';

        if (self::checkUser($login, $password)) {
            $_SESSION['login'] = $login;
            Route::Profile();
        }

        setcookie('invalidLogin', $login, time() + 3600, '/');
        setcookie('invalidPassword', '', time() - 3600, '/');
        Route::Main();
    }

    public static function getLogin(): string {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['login'])) {
            $_SESSION['login'] = 'guest';
        }

        return $_SESSION['login'];
    }

    public static function checkUser(?string $username, ?string $password): bool {
        $username = trim((string)$username);
        $password = (string)$password;

        if ($username === '' || $password === '') {
            return false;
        }

        $stmt = Database::connection()->prepare('select login, password from users where login = :login limit 1');
        $stmt->execute(['login' => $username]);
        $user = $stmt->fetch();

        if (!$user) {
            return false;
        }

        if (password_verify($password, $user['password'])) {
            return true;
        }

        if (hash_equals($user['password'], $password)) {
            self::updatePassword($username, $password);
            return true;
        }

        return false;
    }

    public static function register($login, $password, $name): void {
        self::getLogin();

        $login = trim((string)$login);
        $password = (string)$password;
        $name = trim((string)$name);

        if (!self::checkUsernameEmpty($login)) {
            self::restoreRegisterForm($login, '', $name, 'LoginNotEmpty');
            Route::Register();
        }

        if ($login === $password) {
            self::restoreRegisterForm($login, '', $name, 'Equals');
            Route::Register();
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = Database::connection()->prepare('insert into users (login, password, name) values (:login, :password, :name)');
        $stmt->execute([
            'login' => $login,
            'password' => $passwordHash,
            'name' => $name,
        ]);

        $info = self::getInfo($login);
        Model_Xml::makeXmlData($info['login'], [
            'login' => $info['login'],
            'password' => $info['password'],
            'name' => $info['name'],
        ]);

        Model_Sender::sendXml('/input/'.$info['login'].'.xml');
        $_SESSION['login'] = $login;
        Route::Profile();
    }

    public static function getInfo($login): array {
        $stmt = Database::connection()->prepare('select id, login, password, name from users where login = :login limit 1');
        $stmt->execute(['login' => $login]);
        $result = $stmt->fetch();

        return $result ?: [];
    }

    public static function checkUsernameEmpty($login): bool {
        $stmt = Database::connection()->prepare('select 1 from users where login = :login limit 1');
        $stmt->execute(['login' => $login]);

        return !$stmt->fetchColumn();
    }

    private static function updatePassword(string $login, string $password): void {
        $stmt = Database::connection()->prepare('update users set password = :password where login = :login');
        $stmt->execute([
            'login' => $login,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);
    }

    private static function restoreRegisterForm(string $login, string $password, string $name, string $error): void {
        setcookie('Login', $login, time() + 3600, '/');
        setcookie('Password', $password, time() + 3600, '/');
        setcookie('Name', $name, time() + 3600, '/');
        setcookie($error, '1', time() + 3600, '/');
    }
}
