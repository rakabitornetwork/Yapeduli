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
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->date('visit_date')->index();
            $table->string('visitor_hash', 64);
            $table->string('ip_address', 45)->nullable();
            $table->string('device', 20);
            $table->string('os', 50);
            $table->string('browser', 50);
            $table->string('referrer', 500)->nullable();
            $table->string('referrer_host')->nullable();
            $table->string('language', 20)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
