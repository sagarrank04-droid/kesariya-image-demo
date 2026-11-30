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
        Schema::create('garments', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('category')->default('saree'); // saree, kurti, lehenga, anarkali, choli
            $table->string('original_image_path');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->timestamps();
        });

        Schema::create('vton_jobs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('garment_id')->constrained('garments')->onDelete('cascade');
            $table->string('status')->default('queued'); // queued, processing_segmentation, processing_drape, completed, failed
            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->string('current_step_message')->nullable();
            $table->json('target_angles')->nullable();
            $table->decimal('compute_time_seconds', 6, 2)->default(0.00);
            $table->decimal('estimated_cost_inr', 6, 2)->default(0.48);
            $table->string('modal_execution_id')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();
        });

        Schema::create('job_angles', function (Blueprint $table) {
            $table->id();
            $table->uuid('vton_job_id');
            $table->foreign('vton_job_id')->references('id')->on('vton_jobs')->onDelete('cascade');
            $table->string('angle_key'); // front, back, side, closeup
            $table->string('angle_title');
            $table->string('output_image_path');
            $table->string('mask_image_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_angles');
        Schema::dropIfExists('vton_jobs');
        Schema::dropIfExists('garments');
    }
};
