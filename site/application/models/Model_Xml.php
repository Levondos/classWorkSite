<?php

class Model_Xml extends Model {
    public static function makeXmlData($login, $data): string {
        $root = dirname(__DIR__, 2);
        $directory = $root.'/input';

        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $body = '';

        foreach ($data as $key => $value) {
            $body .= '<'.$key.'>'.htmlspecialchars((string)$value, ENT_XML1, 'UTF-8').'</'.$key.'>';
        }

        $local = $directory.'/'.$login.'.xml';
        file_put_contents($local, '<?xml version="1.0"?>'.PHP_EOL.'<root>'.$body.'</root>'.PHP_EOL);

        return '/input/'.$login.'.xml';
    }
}
