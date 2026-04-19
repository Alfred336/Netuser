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
        Schema::create('devices', function (Blueprint $table) {
        $table->id();
        $table->string('mac_address')->unique();
        $table->ipAddress('ip_address')->nullable();
        $table->string('user_name')->nullable(); // Your label
        $table->string('device_name')->nullable();
        $table->string('vendor')->nullable();
        $table->timestamp('last_seen')->nullable();
        $table->enum('status', ['online', 'offline'])->default('offline');
        $table->timestamps();
        $table->index('mac_address');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
