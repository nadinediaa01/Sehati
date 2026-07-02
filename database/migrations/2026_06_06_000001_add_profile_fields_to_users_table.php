<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('national_id')->unique()->after('id');
            $table->string('phone')->nullable()->after('email');
            $table->date('birth_date')->nullable()->after('phone');
            $table->string('gender')->nullable()->after('birth_date');
            $table->boolean('has_disability')->default(false)->after('gender');
            $table->string('disability_type')->nullable()->after('has_disability');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['national_id']);
            $table->dropColumn([
                'national_id',
                'phone',
                'birth_date',
                'gender',
                'has_disability',
                'disability_type',
            ]);
        });
    }
};
