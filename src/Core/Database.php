<?php

namespace App\Core;

class Database
{
    private static ?\PDO $pdo = null;

    public static function conn(): \PDO
    {
        if (self::$pdo === null) {
            $path = Config::get('db_path');
            $isNew = !is_file($path);

            self::$pdo = new \PDO('sqlite:' . $path);
            self::$pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            self::$pdo->exec('PRAGMA foreign_keys = ON;');

            if ($isNew) {
                self::applySchema();
            }
        }

        return self::$pdo;
    }

    private static function applySchema(): void
    {
        $schema = file_get_contents(Config::get('base_path') . '/database/schema.sql');
        self::$pdo->exec($schema);
    }
}
