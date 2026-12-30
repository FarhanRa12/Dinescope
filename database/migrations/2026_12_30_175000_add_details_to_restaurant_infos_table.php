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
        Schema::table('restaurant_infos', function (Blueprint $table) {
            $table->string('email')->nullable()->after('phone');
            $table->string('weekend_hours')->nullable()->after('opening_hours');
            $table->json('facilities')->nullable()->after('weekend_hours');
            $table->string('interior_image')->nullable()->after('image');
            $table->string('exterior_image')->nullable()->after('interior_image');
            $table->boolean('is_active')->default(true)->after('exterior_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurant_infos', function (Blueprint $table) {
            $table->dropColumn([
                'email',
                'weekend_hours',
                'facilities',
                'interior_image',
                'exterior_image',
                'is_active',
            ]);
        });
    }
};
