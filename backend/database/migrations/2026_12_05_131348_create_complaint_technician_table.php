<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaint_technician', function (Blueprint $table) {
            $table->id();

            $table->foreignId('complaint_id')
                ->constrained('complaints')
                ->cascadeOnDelete();

            $table->foreignId('technician_id')
                ->constrained('technicians')
                ->restrictOnDelete();

            $table->foreignId('assigned_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('status')->default('ditugaskan');
            $table->text('notes')->nullable();
            $table->timestamp('assigned_at')->useCurrent();

            $table->timestamps();

            $table->unique(
                ['complaint_id', 'technician_id'],
                'complaint_technician_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaint_technician');
    }
};
