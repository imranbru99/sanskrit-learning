<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sandhi_lessons', function (Blueprint $table) {
            $table->id();
            $table->string('lesson_title');
            $table->string('topic_name');
            $table->date('taught_on')->nullable();
            $table->string('homework');
            $table->string('level');
            $table->boolean('ready')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sandhi_lessons');
    }
};
