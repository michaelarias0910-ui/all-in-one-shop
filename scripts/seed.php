<?php
// scripts/seed.php
require __DIR__ . '/../backend/includes/database.php';

$dir = __DIR__ . '/../database/seeders/';
$files = scandir($dir);

echo "🌱 Seeding database...\n";

foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) === 'sql') {
        $sql = file_get_contents($dir . $file);
        try {
            $pdo->exec($sql);
            echo "✅ Seeded: $file\n";
        } catch (PDOException $e) {
            echo "❌ Error in $file: " . $e->getMessage() . "\n";
        }
    }
}
