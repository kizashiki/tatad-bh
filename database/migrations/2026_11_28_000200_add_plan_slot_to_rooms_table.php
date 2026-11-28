<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            // Position on the 2D floor plan (see App\Support\FloorPlan), e.g. A1, B3, X2.
            $table->string('plan_slot', 10)->nullable()->after('floor');
            $table->unique(['floor', 'plan_slot']);
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropUnique(['floor', 'plan_slot']);
            $table->dropColumn('plan_slot');
        });
    }
};
