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
        Schema::table('users', function (Blueprint $table) {
            // Additional Details fields
            $table->string('first_name')->nullable()->after('name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('mother_name')->nullable()->after('telephone_no');
            $table->string('blood', 10)->nullable()->after('mother_name');
            $table->string('weight', 10)->nullable()->after('blood');
            $table->string('height', 10)->nullable()->after('weight');
            $table->string('ethnic')->nullable()->after('height');
            $table->string('passport')->nullable()->after('ethnic');
            $table->string('tax')->nullable()->after('passport');
            
            // Bank Information fields
            $table->string('bank_name')->nullable()->after('tax');
            $table->text('bank_address')->nullable()->after('bank_name');
            $table->string('bank_account')->nullable()->after('bank_address');
            $table->string('account_name')->nullable()->after('bank_account');
            $table->string('bank_code')->nullable()->after('account_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'last_name',
                'mother_name',
                'blood',
                'weight',
                'height',
                'ethnic',
                'passport',
                'tax',
                'bank_name',
                'bank_address',
                'bank_account',
                'account_name',
                'bank_code',
            ]);
        });
    }
};
