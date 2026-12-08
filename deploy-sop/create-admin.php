<?php

declare(strict_types=1);

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Validator;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

if (PHP_SAPI !== 'cli') {
    exit(1);
}

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$name = text('Nama admin', required: true);
$email = text('Email admin', required: true);
$secret = password('Password admin', required: true);
$confirmation = password('Ulangi password admin', required: true);

$validator = Validator::make(
    ['name' => trim($name), 'email' => trim($email), 'password' => $secret, 'password_confirmation' => $confirmation],
    ['name' => 'required|string|max:255', 'email' => 'required|email|max:255|unique:users,email', 'password' => 'required|string|min:12|max:72|confirmed'],
);

if ($validator->fails()) {
    fwrite(STDERR, implode(PHP_EOL, $validator->errors()->all()).PHP_EOL);
    exit(1);
}

$user = new User([
    'name' => trim($name),
    'email' => trim($email),
    'password' => $secret,
    'role' => UserRole::ADMIN,
    'is_active' => true,
]);

$user->email_verified_at = now();
$user->save();

fwrite(STDOUT, "Akun admin dibuat.\n");
