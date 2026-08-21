<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$user = new class implements Illuminate\Contracts\Auth\Authenticatable { public $name = 'Test User'; public $school; public function getAuthIdentifierName() { return 'name'; } public function getAuthIdentifier() { return 1; } public function getAuthPassword() { return null; } public function getRememberToken() { return null; } public function setRememberToken($value) {} public function getRememberTokenName() { return 'remember_token'; } };
$app['auth']->guard()->setUser($user);
$view = $app->make(Illuminate\View\Factory::class);
$html = $view->make('librarian.layouts.app', [
    'studentCounts' => [],
    'catalogData' => [],
    'fundData' => [],
    'operationData' => [],
    'selectedLanguage' => null,
    'showOnboarding' => false,
    'accessPending' => false,
    'libraryProfile' => null,
    'profileEditable' => true,
    'profileExpiresAt' => null,
    'statisticsData' => [],
])->render();
file_put_contents('storage/framework/views/rendered_app.html', $html);
echo 'rendered';
