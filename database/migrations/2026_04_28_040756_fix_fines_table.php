<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('fines', function (Blueprint $table) {

        // drop wrong columns (only if they exist)
        if (Schema::hasColumn('fines', 'amount')) {
            $table->dropColumn('amount');
        }

        if (Schema::hasColumn('fines', 'is_paid')) {
            $table->dropColumn('is_paid');
        }

        // ensure correct ones exist
        if (!Schema::hasColumn('fines', 'fine_amount')) {
            $table->decimal('fine_amount', 10, 2)->default(0);
        }

        if (!Schema::hasColumn('fines', 'days_late')) {
            $table->integer('days_late')->default(0);
        }

        if (!Schema::hasColumn('fines', 'status')) {
            $table->string('status')->default('unpaid');
        }

        if (!Schema::hasColumn('fines', 'fine_date')) {
            $table->date('fine_date')->nullable();
        }
    });
}

public function down(): void
{
    // optional rollback
}
};
