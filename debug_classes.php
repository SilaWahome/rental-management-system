<?php
require __DIR__ . '/vendor/autoload.php';

$classes = [
    'Filament\Actions\Action',
    'Filament\Tables\Actions\Action',
];

foreach ($classes as $class) {
    echo "$class: " . (class_exists($class) ? "EXISTS" : "MISSING") . PHP_EOL;
}
