<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$admin = \App\Models\User::factory()->create(['role' => \App\Models\User::ROLE_SUPER_ADMIN]);
echo $admin->isSuperAdmin() ? "IS ADMIN\n" : "NOT ADMIN\n";
echo \Illuminate\Support\Facades\Gate::forUser($admin)->allows('scan', \App\Models\QrTicket::class) ? "CAN SCAN\n" : "CANNOT SCAN\n";
