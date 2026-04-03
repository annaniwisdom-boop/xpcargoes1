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
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_code')->unique();
            $table->decimal('length', 10, 2);
            $table->decimal('width', 10, 2);
            $table->decimal('height', 10, 2);
            $table->string('type_of_goods');
            $table->string('origin_location');
            $table->string('current_location')->nullable();
            $table->string('delivery_mode');
            $table->decimal('fees_paid', 10, 2);
            $table->enum('status', ['Registered', 'Approved by Courier', 'In Transit', 'Held', 'Ready for Pickup', 'Delivered'])->default('Registered');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
