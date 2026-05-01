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
        if (Schema::hasTable('trainings')) {
            return;
        }

        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('classification');
            $table->string('registration_type');
            $table->decimal('registration_fee', 10, 2)->nullable();
            $table->string('conducted_by');
            $table->unsignedInteger('hours');
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('with_cert')->default(false);
            $table->string('certificate_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally left empty so rollback does not remove a table that may
        // already be managed by the original create migration.
    }
};
