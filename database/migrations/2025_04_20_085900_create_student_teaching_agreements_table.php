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
        Schema::create('student_teaching_agreements', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('interval', ['weekly', 'biweekly', 'monthly']);
            $table->tinyInteger('weekday'); // 0 = Sunday, 1 = Monday, etc.
            $table->time('time');
            $table->integer('duration', false, true); // Duration in minutes
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_teaching_agreements');
    }
};
