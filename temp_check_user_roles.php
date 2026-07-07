<?php

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

foreach (App\Models\User::all() as $user) {
    echo $user->email . ' | ' . ($user->role ?? 'no role') . PHP_EOL;
}
