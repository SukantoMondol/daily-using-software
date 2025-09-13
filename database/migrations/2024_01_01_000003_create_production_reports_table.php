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
        Schema::create('production_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('machine_id')->constrained()->onDelete('cascade');
            $table->date('report_date');
            $table->enum('shift', ['day', 'night'])->default('day');
            $table->integer('total_available_days')->default(1);
            $table->integer('total_available_time_minutes')->default(0);
            $table->integer('total_unplanned_time_minutes')->default(0);
            $table->decimal('unplanned_percent', 5, 2)->default(0);
            $table->integer('total_planned_time_minutes')->default(0);
            $table->integer('total_mr_num')->default(0);
            $table->integer('std_mr_time_minutes')->default(0);
            $table->integer('total_mr_time_minutes')->default(0);
            $table->integer('available_production_time_minutes')->default(0);
            $table->decimal('production_time_percent', 5, 2)->default(0);
            $table->string('uom_production')->nullable();
            $table->decimal('expected_production', 15, 2)->default(0);
            $table->decimal('actual_production', 15, 2)->default(0);
            $table->decimal('actual_hourly_speed', 10, 2)->default(0);
            $table->decimal('achievement_percent', 5, 2)->default(0);
            $table->integer('required_manpower')->default(0);
            $table->integer('availe_manpower')->default(0);
            $table->integer('availe_jpp_cpp')->default(0);
            $table->integer('availe_contract_labour')->default(0);
            $table->integer('total_labour')->default(0);
            $table->text('remarks')->nullable();
            $table->timestamps();
            
            $table->index(['report_date', 'shift']);
            $table->index(['machine_id', 'report_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('production_reports');
    }
};

