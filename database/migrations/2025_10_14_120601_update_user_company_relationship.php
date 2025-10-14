<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Backup data untuk migrasi relasi
        $companyUsers = DB::table('companies')
            ->join('users', 'companies.user_id', '=', 'users.id')
            ->select('companies.id as company_id', 'users.id as user_id')
            ->get();

        // Tambah company_id ke table users
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('company_id')->nullable()->after('role');
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('set null');
        });

        // Migrate data: set company_id pada users berdasarkan relasi lama
        foreach ($companyUsers as $companyUser) {
            DB::table('users')
                ->where('id', $companyUser->user_id)
                ->update(['company_id' => $companyUser->company_id]);
        }

        // Hapus user_id dari table companies
        Schema::table('companies', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Backup data untuk rollback
        $usersWithCompany = DB::table('users')
            ->whereNotNull('company_id')
            ->select('id as user_id', 'company_id')
            ->get();

        // Tambah kembali user_id ke companies
        Schema::table('companies', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->after('id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Restore data: set user_id pada companies
        foreach ($usersWithCompany as $userCompany) {
            DB::table('companies')
                ->where('id', $userCompany->company_id)
                ->update(['user_id' => $userCompany->user_id]);
        }

        // Hapus company_id dari users
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->dropColumn('company_id');
        });
    }
};
