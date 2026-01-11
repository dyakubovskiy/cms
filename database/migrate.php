<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Doctrine\DBAL\DriverManager;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

try {
    $connection = DriverManager::getConnection([
        'driver'   => 'pdo_pgsql',
        'host'     => $_ENV['DB_HOST'],
        'port'     => $_ENV['DB_PORT'],
        'dbname'   => $_ENV['DB_NAME'],
        'user'     => $_ENV['DB_USER'],
        'password' => $_ENV['DB_PASSWORD'],
    ]);

    echo "🔌 Connected to database\n";

    $connection->executeStatement(<<<SQL
        CREATE TABLE IF NOT EXISTS migrations (
            migration VARCHAR(255) PRIMARY KEY,
            executed_at TIMESTAMP NOT NULL DEFAULT NOW()
        )
        SQL);

    $migrationFiles = glob(__DIR__ . '/migrations/*.sql');
    sort($migrationFiles);

    foreach ($migrationFiles as $file) {
        $migrationName = basename($file, '.sql');

        $executed = $connection->fetchOne(
            'SELECT COUNT(*) FROM migrations WHERE migration = ? LIMIT 1',
            [$migrationName]
        );

        if ($executed > 0) {
            echo "⏭️  Skipping {$migrationName} (already executed)\n";
            continue;
        }

        echo "🚀 Running {$migrationName}...\n";

        $sql = file_get_contents($file);
        $connection->executeStatement($sql);

        echo "✅ Completed {$migrationName}\n";
    }

    echo "\n✨ All migrations completed!\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}