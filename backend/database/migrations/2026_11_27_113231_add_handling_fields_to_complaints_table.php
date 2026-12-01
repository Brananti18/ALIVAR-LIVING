<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->string('photo_path')->nullable();
            $table->text('owner_reply')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('owner_replied_at')->nullable();
            $table->timestamp('tenant_confirmed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropColumn([
                'photo_path',
                'owner_reply',
                'rejection_reason',
                'owner_replied_at',
                'tenant_confirmed_at',
            ]);
        });
    }
};
