<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$schools = App\Models\School::orderBy('id')->get();
echo "SCHOOL LIST:\n";
foreach ($schools as $school) {
    echo sprintf("%d | %s | %s\n", $school->id, $school->name, $school->status ?? '');
}
