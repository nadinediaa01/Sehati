<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('shelter_center_name')->nullable()->after('disability_type');
            $table->text('detailed_address')->nullable()->after('shelter_center_name');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'shelter_center_name',
                'detailed_address',
            ]);
        });
    }
};
