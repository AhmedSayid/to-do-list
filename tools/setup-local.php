<?php
// Builds an isolated SQLite copy; never connects to the production database.
$root = dirname(__DIR__);
chdir($root);
if (file_exists('.env') && !file_exists('.env.server-backup')) copy('.env', '.env.server-backup');
$env = file_get_contents('.env.example');
$settings = ['APP_NAME' => '"Momayaz Tasks"', 'APP_ENV' => 'local', 'APP_DEBUG' => 'true', 'APP_URL' => 'http://127.0.0.1:8089', 'APP_LOCALE' => 'ar', 'APP_TIMEZONE' => 'Africa/Cairo', 'DB_CONNECTION' => 'sqlite', 'DB_DATABASE' => '"'.str_replace('\\', '/', $root).'/database/database.sqlite"', 'SESSION_DRIVER' => 'file', 'CACHE_STORE' => 'file', 'QUEUE_CONNECTION' => 'sync', 'MAIL_MAILER' => 'log'];
$settings['PUBLIC_STORAGE_PATH'] = '"'.str_replace('\\', '/', $root).'/public/storage"';
foreach ($settings as $key => $value) {
    $env = preg_replace('/^'.preg_quote($key, '/').'=.*$/m', $key.'='.$value, $env, -1, $count);
    if (!$count) $env .= "\n$key=$value\n";
}
file_put_contents('.env', $env);
foreach (['storage/framework/cache/data', 'storage/framework/sessions', 'storage/framework/views', 'storage/logs', 'bootstrap/cache'] as $dir) if (!is_dir($dir)) mkdir($dir, 0777, true);
if (!file_exists('database/database.sqlite')) touch('database/database.sqlite');
if (file_exists('public/hot')) unlink('public/hot');
$php = escapeshellarg(PHP_BINARY);
passthru($php.' artisan config:clear', $code); if ($code) exit($code);
passthru($php.' artisan key:generate --force', $code); if ($code) exit($code);
passthru($php.' artisan migrate --force', $code); if ($code) exit($code);
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$data = json_decode(file_get_contents('database/server-data.json'), true, 512, JSON_THROW_ON_ERROR);
Illuminate\Support\Facades\DB::transaction(function () use ($data) {
    foreach (['users', 'projects', 'tasks'] as $table) {
        if (Illuminate\Support\Facades\DB::table($table)->exists()) throw new RuntimeException('Local database already has data; refusing to overwrite.');
        foreach ($data[$table] as $row) Illuminate\Support\Facades\DB::table($table)->insert($row);
        echo $table.': '.count($data[$table]).PHP_EOL;
    }
});
// Windows cannot always create symlinks; copy attachments for the local instance.
if (!is_dir('public/storage')) mkdir('public/storage', 0777, true);
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator('storage/app/public', FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::SELF_FIRST);
foreach ($it as $file) {
    $target = 'public/storage/'.substr($file->getPathname(), strlen('storage/app/public') + 1);
    if ($file->isDir()) { if (!is_dir($target)) mkdir($target, 0777, true); }
    else copy($file->getPathname(), $target);
}
echo "Local copy ready.\n";
