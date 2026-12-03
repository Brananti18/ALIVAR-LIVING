<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('tenants', 'property_id')) {
            Schema::table('tenants', function (Blueprint $table) {
                $table->foreignId('property_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('properties')
                    ->nullOnDelete();
            });
        }

        DB::statement(
            'UPDATE tenants
             SET property_id = (
                 SELECT rooms.property_id
                 FROM rooms
                 WHERE rooms.id = tenants.room_id
             )
             WHERE property_id IS NULL AND room_id IS NOT NULL'
        );
    }

    public function down(): void
    {
        if (Schema::hasColumn('tenants', 'property_id')) {
            Schema::table('tenants', function (Blueprint $table) {
                $table->dropForeign(['property_id']);
                $table->dropColumn('property_id');
            });
        }
    }
};