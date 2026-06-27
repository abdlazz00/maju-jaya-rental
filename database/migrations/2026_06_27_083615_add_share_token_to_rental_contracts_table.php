<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rental_contracts', function (Blueprint $table) {
            $table->string('share_token', 64)->nullable()->unique()->after('contract_number');
        });

        // Backfill existing contracts
        DB::table('rental_contracts')->whereNull('share_token')->lazyById()->each(function ($row) {
            DB::table('rental_contracts')
                ->where('id', $row->id)
                ->update(['share_token' => Str::random(48)]);
        });
    }

    public function down(): void
    {
        Schema::table('rental_contracts', function (Blueprint $table) {
            $table->dropColumn('share_token');
        });
    }
};
