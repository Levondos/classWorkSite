<?php

class Controller_Users extends Controller {
    public function action_login(): void {
        Model_User::login();
    }

    public function action_register(): void {
        Model_User::getLogin();

        if (!isset($_POST['login'])) {
            self::clearRegisterCookies();
            $this->view->generate('users/register.php', 'overall/template.php');
            return;
        }

        Model_User::register($_POST['login'] ?? '', $_POST['password'] ?? '', $_POST['name'] ?? '');
    }

    public function action_logout(): void {
        Model_User::getLogin();
        $_SESSION = [];
        session_destroy();
        Route::Main();
    }

    public function action_profile(): void {
        if (Model_User::getLogin() === 'guest') {
            Route::Main();
        }

        $data = Model_User::getInfo($_SESSION['login']);

        if (!$data) {
            Route::Main();
        }

        $this->view->generate('users/profile.php', 'overall/template.php', $data);
    }

    private static function clearRegisterCookies(): void {
        foreach (['Login', 'Password', 'Name', 'LoginNotEmpty', 'Equals'] as $cookie) {
            if (isset($_COOKIE[$cookie])) {
                setcookie($cookie, '', time() - 3600, '/');
            }
        }
    }
}
