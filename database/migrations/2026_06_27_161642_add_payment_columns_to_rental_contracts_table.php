<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rental_contracts', function (Blueprint $table) {
            $table->decimal('dp_percentage', 5, 2)->default(50)->after('share_token');
            $table->decimal('dp_amount', 12, 2)->nullable()->after('dp_percentage');
            $table->boolean('dp_paid')->default(false)->after('dp_amount');
            $table->timestamp('dp_paid_at')->nullable()->after('dp_paid');
            $table->string('dp_payment_method', 30)->nullable()->after('dp_paid_at');
            $table->decimal('final_amount', 12, 2)->nullable()->after('dp_payment_method');
            $table->boolean('final_paid')->default(false)->after('final_amount');
            $table->timestamp('final_paid_at')->nullable()->after('final_paid');
            $table->string('final_payment_method', 30)->nullable()->after('final_paid_at');
        });
    }

    public function down(): void
    {
        Schema::table('rental_contracts', function (Blueprint $table) {
            $table->dropColumn([
                'dp_percentage', 'dp_amount', 'dp_paid', 'dp_paid_at', 'dp_payment_method',
                'final_amount', 'final_paid', 'final_paid_at', 'final_payment_method',
            ]);
        });
    }
};
