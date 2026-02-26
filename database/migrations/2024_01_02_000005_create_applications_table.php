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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('platform_id')->nullable()->constrained()->onDelete('set null');
            
            // Basic Info
            $table->string('position_title');
            $table->string('company_name')->nullable();
            $table->date('application_date');
            
            // Status & Follow-up
            $table->string('status', 50)->default('draft'); // Usaremos enum en el modelo
            $table->dateTime('next_follow_up_at')->nullable();
            
            // Job Details
            $table->string('job_url')->nullable();
            $table->decimal('salary_offered', 12, 2)->nullable();
            $table->string('currency', 3)->default('COP');
            $table->boolean('is_remote')->default(false);
            
            // Contact
            $table->string('contact_name')->nullable();
            $table->string('contact_email')->nullable();
            
            // Notes
            $table->longText('notes')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('user_id');
            $table->index('platform_id');
            $table->index('status');
            $table->index('application_date');
            $table->index('next_follow_up_at');
            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'application_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
