<?php
// app/Core/Database.php
// Crée UNE seule connexion PDO à la base et la réutilise partout.
declare(strict_types=1);

final class Database
{
    private static ?PDO $pdo = null;

    public static function connection(array $config): PDO
    {
        if (self::$pdo === null) {
            $db  = $config['db'];
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                $db['host'], $db['name'], $db['charset']
            );

            self::$pdo = new PDO($dsn, $db['user'], $db['pass'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // erreurs SQL = exceptions
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // résultats en tableaux associatifs
                PDO::ATTR_EMULATE_PREPARES   => false,                   // vraies requêtes préparées
            ]);
        }

        return self::$pdo;
    }
}