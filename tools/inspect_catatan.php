<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\CatatanKasus;

$laporanId = $argv[1] ?? 1;
$rows = CatatanKasus::where('laporan_id', $laporanId)->with(['konselor'])->orderBy('created_at','asc')->get();
foreach ($rows as $c) {
    echo implode("\t", [
        $c->id,
        $c->laporan_id,
        $c->bk_id,
        str_replace(["\r", "\n"], [' ', ' '], substr($c->isi_catatan, 0, 200)),
        $c->konselor?->nama ?? 'NULL',
        $c->created_at?->toDateTimeString() ?? 'NULL'
    ]) . PHP_EOL;
}
if ($rows->isEmpty()) echo "(no rows)\n";
