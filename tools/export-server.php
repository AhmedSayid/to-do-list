<?php
// Read-only export. Run from the production project directory over SSH.
require getcwd().'/vendor/autoload.php';
$app = require getcwd().'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$data = [];
Illuminate\Support\Facades\DB::transaction(function () use (&$data) {
    foreach (['users', 'projects', 'tasks'] as $table) {
        $data[$table] = Illuminate\Support\Facades\DB::table($table)->orderBy('id')->get()->all();
    }
});
file_put_contents('/tmp/codex-todo-data.json', json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
chmod('/tmp/codex-todo-data.json', 0600);
foreach ($data as $table => $rows) echo $table.': '.count($rows).PHP_EOL;
