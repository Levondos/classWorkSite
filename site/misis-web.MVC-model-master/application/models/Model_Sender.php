<?php

class Model_Sender extends Model {
    public static function sendXml($link): void {
        self::saveXmlData($link);
    }

    public static function saveXmlData($link): bool {
        $path = self::localPath((string)$link);

        if ($path === null || !is_file($path)) {
            return false;
        }

        $content = file_get_contents($path);
        $login = trim(self::xmlValue($content, 'login'));
        $password = self::xmlValue($content, 'password');
        $name = trim(self::xmlValue($content, 'name'));

        if ($login === '') {
            return false;
        }

        $root = dirname(__DIR__, 2);
        $output = $root.'/output';

        if (!is_dir($output)) {
            mkdir($output, 0775, true);
        }

        file_put_contents($output.'/'.$login.'.xml', $content);

        $stmt = Database::connection()->prepare(
            'insert into userssec (login, password, name) values (:login, :password, :name) on conflict (login) do update set password = excluded.password, name = excluded.name'
        );
        $stmt->execute([
            'login' => $login,
            'password' => $password,
            'name' => $name,
        ]);

        return true;
    }

    private static function localPath(string $link): ?string {
        $root = realpath(dirname(__DIR__, 2));
        $path = parse_url($link, PHP_URL_PATH) ?: $link;
        $path = ltrim($path, '/');
        $full = realpath($root.'/'.$path);

        if ($root === false || $full === false || !str_starts_with($full, $root)) {
            return null;
        }

        return $full;
    }

    private static function xmlValue(string $content, string $tag): string {
        if (preg_match('/<'.$tag.'>(.*?)<\\/'.$tag.'>/s', $content, $matches) !== 1) {
            return '';
        }

        return html_entity_decode($matches[1], ENT_XML1, 'UTF-8');
    }
}
