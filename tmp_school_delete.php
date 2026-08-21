<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use App\Models\School;
$keep = ['МТМУ №1', 'МТМУ №2', 'МТМУ №3', 'МТМУ №4'];
$deleted = School::whereNotIn('name', $keep)->delete();
echo "Deleted schools: $deleted\n";
$remaining = School::whereIn('name', $keep)->orderBy('name')->get();
echo "Remaining:\n";
foreach ($remaining as $school) {
    echo sprintf("%d | %s | %s\n", $school->id, $school->name, $school->status ?? '');
}
