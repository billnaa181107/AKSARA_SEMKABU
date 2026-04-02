<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Test the download logic
$ids = App\Models\Gallery::latest()->take(2)->pluck('id')->toArray();
var_dump("IDs selected: ", $ids);

$livewireComponent = app()->make(App\Livewire\Dashboard::class);
try {
    $result = $livewireComponent->bulkDownload($ids);
    var_dump("Return from bulkDownload:", get_class($result));
} catch (\Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
