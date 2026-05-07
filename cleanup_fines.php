<?php

require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

// Delete fines with 0 days late
$deleted = DB::table('fines')->where('days_late', '=', 0)->delete();
echo "✓ Deleted $deleted invalid fines with 0 days late\n\n";

// Show remaining unpaid fines
$unpaid = DB::table('fines')->where('status', 'unpaid')->get();
echo "Remaining unpaid fines: " . $unpaid->count() . "\n";
foreach ($unpaid as $row) {
    echo "  ID: {$row->id}, Amount: {$row->fine_amount}, Days: {$row->days_late}, Status: {$row->status}\n";
}

// Show remaining paid fines
$paid = DB::table('fines')->where('status', 'paid')->get();
echo "\nPaid fines: " . $paid->count() . "\n";
foreach ($paid as $row) {
    echo "  ID: {$row->id}, Amount: {$row->fine_amount}, Days: {$row->days_late}, Status: {$row->status}\n";
}
