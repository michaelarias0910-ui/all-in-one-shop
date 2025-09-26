<?php
// scripts/migrate.php
require __DIR__ . '/../backend/includes/database.php';

$dir = __DIR__ . '/../database/migrations/';
$files = scandir($dir);

echo "🚀 Running migrations...\n";

foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) === 'sql') {
        $sql = file_get_contents($dir . $file);
        try {
            $pdo->exec($sql);
            echo "✅ Migrated: $file\n";
        } catch (PDOException $e) {
            echo "❌ Error in $file: " . $e->getMessage() . "\n";
        }
    }
}
