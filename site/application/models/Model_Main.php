<?php

class Model_Main extends Model {
    public static function index(): void {
        if (Model_User::getLogin() !== 'guest') {
            Route::Profile();
        }
    }
}
