<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('brand');
            $table->string('model');
            $table->unsignedSmallInteger('year');
            $table->string('license_plate')->unique();
            $table->string('color');
            $table->string('transmission'); // manual / automatic
            $table->unsignedTinyInteger('seat_capacity');
            $table->string('fuel_type'); // gasoline / diesel / electric / hybrid
            $table->integer('luggage_capacity')->nullable();
            $table->string('vin')->nullable();
            $table->string('engine_number')->nullable();
            $table->string('stnk_number')->nullable();
            $table->date('stnk_expired_date')->nullable();
            $table->decimal('price_per_day', 12, 2);
            $table->string('status')->default('available'); // available / rented / maintenance
            $table->text('description')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('vehicles');
    }
};
