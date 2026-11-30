<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Fix: current_step_message varchar(255) -> text
     * Long error messages (e.g. Replicate API errors) were being truncated.
     */
    public function up(): void
    {
        Schema::table('vton_jobs', function (Blueprint $table) {
            // varchar(255) is too small for long API error messages
            $table->text('current_step_message')->nullable()->change();
            $table->text('error_message')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vton_jobs', function (Blueprint $table) {
            $table->string('current_step_message', 255)->nullable()->change();
            $table->string('error_message', 255)->nullable()->change();
        });
    }
};
