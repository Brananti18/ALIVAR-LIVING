<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('complaints', 'forwarded_at')) {
            Schema::table('complaints', function (Blueprint $table) {
                $table->timestamp('forwarded_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('complaints', 'forwarded_at')) {
            Schema::table('complaints', function (Blueprint $table) {
                $table->dropColumn('forwarded_at');
            });
        }
    }
};