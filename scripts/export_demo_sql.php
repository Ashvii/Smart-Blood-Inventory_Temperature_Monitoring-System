<?php

/**
 * One-off demo SQL exporter for assessment submission.
 * Usage: php scripts/export_demo_sql.php
 */

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$pdo = DB::connection()->getPdo();
$db = DB::getDatabaseName();
$path = __DIR__.'/../database/dumps/demo.sql';

$out = fopen($path, 'w');
if ($out === false) {
    fwrite(STDERR, "Unable to open {$path}\n");
    exit(1);
}

fwrite($out, "-- Smart Blood Inventory Temperature Monitoring System\n");
fwrite($out, '-- Generated: '.now()->toIso8601String()."\n");
fwrite($out, "-- Database: {$db}\n");
fwrite($out, "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\nSET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\n\n");
fwrite($out, "CREATE DATABASE IF NOT EXISTS `{$db}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\n");
fwrite($out, "USE `{$db}`;\n\n");

$tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);

foreach ($tables as $table) {
    fwrite($out, "DROP TABLE IF EXISTS `{$table}`;\n");

    $create = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch(PDO::FETCH_ASSOC);
    $sql = $create['Create Table'] ?? array_values($create)[1];
    fwrite($out, $sql.";\n\n");

    $rows = $pdo->query("SELECT * FROM `{$table}`")->fetchAll(PDO::FETCH_ASSOC);
    if ($rows === []) {
        continue;
    }

    foreach (array_chunk($rows, 50) as $chunk) {
        $cols = array_map(fn ($c) => "`{$c}`", array_keys($chunk[0]));
        $values = [];

        foreach ($chunk as $row) {
            $vals = [];
            foreach ($row as $v) {
                $vals[] = $v === null ? 'NULL' : $pdo->quote((string) $v);
            }
            $values[] = '('.implode(',', $vals).')';
        }

        fwrite(
            $out,
            'INSERT INTO `'.$table.'` ('.implode(',', $cols).") VALUES\n".implode(",\n", $values).";\n\n"
        );
    }
}

fwrite($out, "SET FOREIGN_KEY_CHECKS=1;\n");
fclose($out);

echo 'tables='.count($tables).' bytes='.filesize($path).PHP_EOL;
