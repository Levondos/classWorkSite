<?php

class Controller_Main extends Controller {
    public function action_index(): void {
        Model_Main::index();

        if (isset($_COOKIE['invalidLogin'])) {
            setcookie('invalidLogin', '', time() - 3600, '/');
        }

        if (isset($_COOKIE['invalidPassword'])) {
            setcookie('invalidPassword', '', time() - 3600, '/');
        }

        $this->view->generate('main/index.php', 'overall/template.php');
    }
}
