<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$p = App\Models\Product::first();
if (!$p) {
    echo "NO_PRODUCT\n";
    exit;
}
echo "ID:" . $p->id . "\n";
echo "IMAGE:" . ($p->image ?? 'NULL') . "\n";
$path = $p->image ?? '';
if ($path) {
    echo "public/storage path exists: " . (file_exists(__DIR__ . '/../public/storage/' . $path) ? 'YES' : 'NO') . "\n";
    echo "public path exists: " . (file_exists(__DIR__ . '/../public/' . $path) ? 'YES' : 'NO') . "\n";
}
