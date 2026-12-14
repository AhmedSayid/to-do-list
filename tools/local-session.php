<?php
// Local QA only: create a normal file-backed Laravel session, without changing any password.
chdir(dirname(__DIR__));
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (!$app->environment('local') || config('database.default') !== 'sqlite') exit(1);
$userId = App\Models\Project::select('user_id')->groupBy('user_id')->orderByRaw('COUNT(*) DESC')->value('user_id');
$user = App\Models\User::findOrFail($userId);
$session = app('session')->driver(); $session->start();
Illuminate\Support\Facades\Auth::login($user); $session->save();
$name = config('session.cookie');
$value = Illuminate\Cookie\CookieValuePrefix::create($name, app('encrypter')->getKey()).$session->getId();
$encrypted = app('encrypter')->encrypt($value, false);
if (!is_dir('artifacts')) mkdir('artifacts');
file_put_contents('artifacts/local-session.json', json_encode(['name' => $name, 'value' => $encrypted, 'url' => 'http://127.0.0.1:8089', 'httpOnly' => true, 'sameSite' => 'Lax']));
echo "Local QA session ready.\n";
