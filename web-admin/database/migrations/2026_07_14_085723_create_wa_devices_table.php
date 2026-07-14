<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wa_devices', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->unique();
            $table->string('name');
            $table->string('no_wa')->nullable();
            $table->string('status')->default('disconnected'); // disconnected, connected, error
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wa_devices');
    }
};
