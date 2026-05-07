<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::table('fines', function (Blueprint $table) {
        $table->date('fine_date')->nullable()->after('fine_amount');
    });
}

public function down(): void
{
    Schema::table('fines', function (Blueprint $table) {
        $table->dropColumn('fine_date');
    });
}
};
