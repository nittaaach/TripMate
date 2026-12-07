<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar_path')->nullable()->after('phone');
            $table->string('nik', 32)->nullable()->after('avatar_path');
            $table->date('birth_date')->nullable()->after('nik');
            $table->string('gender', 20)->nullable()->after('birth_date');
            $table->text('address')->nullable()->after('gender');
            $table->string('city', 100)->nullable()->after('address');
            $table->string('province', 100)->nullable()->after('city');
            $table->string('postal_code', 15)->nullable()->after('province');

            $table->string('ktp_path')->nullable()->after('postal_code');
            $table->string('ktp_status', 20)->default('unverified')->after('ktp_path');
            $table->timestamp('ktp_uploaded_at')->nullable()->after('ktp_status');
            $table->timestamp('ktp_verified_at')->nullable()->after('ktp_uploaded_at');

            $table->string('sim_number', 32)->nullable()->after('ktp_verified_at');
            $table->date('sim_expiry')->nullable()->after('sim_number');
            $table->string('sim_path')->nullable()->after('sim_expiry');
            $table->string('sim_status', 20)->default('unverified')->after('sim_path');
            $table->timestamp('sim_uploaded_at')->nullable()->after('sim_status');
            $table->timestamp('sim_verified_at')->nullable()->after('sim_uploaded_at');

            $table->string('preferred_language', 10)->default('id')->after('sim_verified_at');
            $table->string('preferred_timezone', 10)->default('WIB')->after('preferred_language');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'avatar_path',
                'nik',
                'birth_date',
                'gender',
                'address',
                'city',
                'province',
                'postal_code',
                'ktp_path',
                'ktp_status',
                'ktp_uploaded_at',
                'ktp_verified_at',
                'sim_number',
                'sim_expiry',
                'sim_path',
                'sim_status',
                'sim_uploaded_at',
                'sim_verified_at',
                'preferred_language',
                'preferred_timezone',
            ]);
        });
    }
};
