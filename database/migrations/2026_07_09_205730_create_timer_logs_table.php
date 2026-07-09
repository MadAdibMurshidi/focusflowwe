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
    Schema::create('timer_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        // 'completed' means they finished the 25 mins. 'abandoned' means they hit stop early.
        $table->string('status'); 
        $table->integer('duration_minutes')->default(25);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('timer_logs');
}
};
