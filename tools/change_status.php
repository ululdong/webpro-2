<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Laporan;

$id = $argv[1] ?? null;
$status = $argv[2] ?? 'investigasi';
if (! $id) {
    echo "Usage: php tools/change_status.php <laporan_id> [status]\n";
    exit(1);
}

$lap = Laporan::find($id);
if (! $lap) {
    echo "Laporan $id not found\n";
    exit(1);
}

echo "Before: " . $lap->status . PHP_EOL;
$lap->status = $status;
$lap->save();
echo "After: " . $lap->status . PHP_EOL;
