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
    Schema::create('fines', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('borrow_id');
        $table->decimal('amount', 8, 2)->default(0);
        $table->string('reason')->nullable();
        $table->boolean('is_paid')->default(false);

        $table->timestamps();

        // foreign key (safe link)
        $table->foreign('borrow_id')
              ->references('id')
              ->on('borrowed_books')
              ->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fines');
    }
};
