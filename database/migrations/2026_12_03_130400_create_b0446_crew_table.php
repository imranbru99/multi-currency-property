<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0446_crew', function (Blueprint $table) {
            $table->id();
            $table->string('station_name');
            $table->string('badge_code');
            $table->text('crew_note')->nullable();
            $table->string('emergency_name');
            $table->string('language_name');
            $table->boolean('active_crew')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0446_crew');
    }
};
