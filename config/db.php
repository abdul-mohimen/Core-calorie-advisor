<?php
/* ============ CORE CALORIE ADVISOR — PDO Connection + Auto-Bootstrap ============ */
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $host = env('DB_HOST', env('MYSQLHOST', '127.0.0.1'));
        $port = env('DB_PORT', env('MYSQLPORT', '3306'));
        $name = env('DB_NAME', env('MYSQLDATABASE', 'core_calorie_advisor'));
        $user = env('DB_USER', env('MYSQLUSER', 'root'));
        $pass = env('DB_PASS', env('MYSQLPASSWORD', ''));

        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $name);
        try {
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);

            /* Auto-import schema once if database is completely empty (e.g. fresh Railway deploy) */
            $hasUsers = $pdo->query("SHOW TABLES LIKE 'users'")->fetchColumn();
            if (!$hasUsers) {
                $sqlPath = dirname(__DIR__) . '/sql/core_calorie_advisor.sql';
                if (is_readable($sqlPath)) {
                    $rawSql = str_replace('current_timestamp()', 'CURRENT_TIMESTAMP', (string)file_get_contents($sqlPath));
                    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);
                    $pdo->exec($rawSql);
                    $pdo->exec("ALTER TABLE `workout_logs`
                        ADD COLUMN `target_seconds` int(11) NOT NULL DEFAULT 0 AFTER `duration_sec`,
                        ADD COLUMN `blocks_completed` int(11) NOT NULL DEFAULT 0 AFTER `target_seconds`,
                        ADD COLUMN `rest_added_seconds` int(11) NOT NULL DEFAULT 0 AFTER `blocks_completed`,
                        ADD COLUMN `skips_used` int(11) NOT NULL DEFAULT 0 AFTER `rest_added_seconds`");
                    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
                }
            }
        } catch (PDOException $e) {
            @file_put_contents(dirname(__DIR__) . '/logs/db-error.log',
                date('c') . ' ' . $e->getMessage() . PHP_EOL, FILE_APPEND);
            die('<h2 style="font-family:sans-serif">⚠️ Database connect nahi hui.</h2>
                 <p style="font-family:sans-serif">Error: ' . htmlspecialchars($e->getMessage()) . '</p>');
        }
    }
    return $pdo;
}