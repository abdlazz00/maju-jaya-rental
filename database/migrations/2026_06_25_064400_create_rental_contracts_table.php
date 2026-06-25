<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('rental_contracts', function (Blueprint $table) {
            $table->id();
            $table->string('contract_number')->unique();
            $table->foreignId('booking_id')->unique()->constrained('bookings');
            $table->string('status')->default('pending'); // pending / confirmed / returned / closed
            $table->date('agreed_return_date');
            $table->date('actual_return_date')->nullable();
            $table->integer('late_days')->default(0);
            $table->decimal('late_fee_per_day', 12, 2);
            $table->decimal('total_late_fee', 12, 2)->default(0);
            $table->timestamp('signed_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('rental_contracts');
    }
};
