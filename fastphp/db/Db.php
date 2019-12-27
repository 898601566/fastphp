<?php

namespace fastphp\db;

use PDO;
use PDOException;

class Db
{

    static $pdo = null;

    /**
     * 单例,获取pdo实例
     * @return PDO
     */
    public static function instance()
    {
        if (!empty(static::$pdo))
        {
            return static::$pdo;
        }
        else
        {
            try
            {
                $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8', DB_HOST, DB_NAME);
                $option = [
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ];
                static::$pdo = new \PDO($dsn, DB_USER, DB_PASS, $option);
                return static::$pdo;
            }
            catch (PDOException $pe)
            {
                exit($pe->getMessage());
            }
        }
    }

}
