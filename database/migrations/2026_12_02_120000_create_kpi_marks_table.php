<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_marks', function (Blueprint $table) {
            $table->id();
            $table->string('kpi');
            $table->date('week_of')->nullable();
            $table->decimal('target', 12, 2)->default(0);
            $table->decimal('actual', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_marks');
    }
};
