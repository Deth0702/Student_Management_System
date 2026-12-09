<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->timestamp('graduated_at')->nullable()->after('status');
        });

        // Backfill: existing graduated students use their last update time.
        DB::table('students')
            ->where('status', 'Graduated')
            ->update(['graduated_at' => DB::raw('updated_at')]);
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('graduated_at');
        });
    }
};
