<?php

class Controller_Sender extends Controller {
    public function action_get(): void {
        $link = $_POST['filelink'] ?? '';

        if (Model_Sender::saveXmlData($link)) {
            echo 'ok';
            return;
        }

        http_response_code(400);
        echo 'bad request';
    }
}
