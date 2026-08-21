<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$compiler = new Illuminate\View\Compilers\BladeCompiler($app['files'], $app['path.storage'] . '/framework/views');
$contents = file_get_contents('resources/views/librarian/layouts/app.blade.php');
try {
    $compiled = $compiler->compileString($contents);
    echo $compiled;
} catch (Throwable $e) {
    echo $e->getMessage() . PHP_EOL;
    echo $e->getFile() . ':' . $e->getLine() . PHP_EOL;
}
