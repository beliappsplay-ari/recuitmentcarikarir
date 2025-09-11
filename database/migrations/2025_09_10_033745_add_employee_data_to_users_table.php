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
            $table->string('ktp')->nullable();
            $table->string('npwp_no')->nullable();
            $table->string('jamsostek_no')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('place_of_birth')->nullable();
            $table->enum('sex', ['Male', 'Female'])->nullable();
            $table->enum('marital_status', ['Single', 'Married', 'Divorced'])->nullable();
            $table->string('religion')->nullable();
            $table->string('nationality')->nullable();
            $table->text('permanent_address')->nullable();
            $table->string('permanent_city')->nullable();
            $table->text('correspondence_address')->nullable();
            $table->string('correspondence_city')->nullable();
            $table->string('telephone_no')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'ktp', 'npwp_no', 'jamsostek_no', 'date_of_birth', 'place_of_birth',
                'sex', 'marital_status', 'religion', 'nationality',
                'permanent_address', 'permanent_city', 'correspondence_address',
                'correspondence_city', 'telephone_no'
            ]);
        });
    }
};
