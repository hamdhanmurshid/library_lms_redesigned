<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GenerateFines extends Command
{
    protected $signature = 'fines:generate';

    protected $description = 'Automatically generate overdue fines';

    public function handle()
    {
        $borrowed = DB::table('borrowed_books')
            ->whereNull('return_date')
            ->get();

        foreach ($borrowed as $b) {

            $due = Carbon::parse($b->due_date);

            if (now()->gt($due)) {

                $daysLate = $due->diffInDays(now());
                $fineAmount = 500; // Fixed 500 LKR for all overdue books

                $exists = DB::table('fines')
                    ->where('borrow_id', $b->id)
                    ->first();

                if (!$exists) {
                    DB::table('fines')->insert([
                        'borrow_id' => $b->id,
                        'fine_amount' => $fineAmount,
                        'days_late' => $daysLate,
                        'fine_date' => now(),
                        'status' => 'unpaid'
                    ]);
                }
            }
        }

        $this->info('Fines generated successfully.');
    }
}