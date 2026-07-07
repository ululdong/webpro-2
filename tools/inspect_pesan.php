<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Pesan;

$laporanId = $argv[1] ?? 1;
$rows = Pesan::where('laporan_id', $laporanId)->with(['bk','siswa'])->orderBy('created_at','asc')->get();
foreach ($rows as $p) {
    echo implode("\t", [
        $p->id,
        $p->laporan_id,
        $p->pengirim,
        str_replace(["\r", "\n"], [' ', ' '], substr($p->isi, 0, 120)),
        $p->bk?->nama ?? 'NULL',
        $p->siswa?->nama ?? 'NULL',
        $p->dibaca_pada ? $p->dibaca_pada->toDateTimeString() : 'UNREAD'
    ]) . PHP_EOL;
}
if ($rows->isEmpty()) echo "(no rows)\n";
