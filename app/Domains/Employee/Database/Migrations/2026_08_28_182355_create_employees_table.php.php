<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Kalnoy\Nestedset\NestedSet;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();

            // User Account
            $table->foreignId('user_id')
                ->nullable()
                ->unique()
                ->constrained('users')
                ->nullOnDelete();

            // Department
            $table->foreignId('department_id')
                ->nullable()
                ->constrained('departments')
                ->nullOnDelete();

            // Hierarchy
            NestedSet::columns($table);

            // Employee Identity
            $table->string('employee_number', 100)->unique();
            $table->string('name');
            $table->string('phone', 30);
            $table->string('email')->unique();
            $table->string('gender', 20);
            $table->date('date_of_birth');
            $table->string('national_id', 50)->unique();
            $table->text('address')->nullable();

            // Employment
            $table->date('hire_date');

            $table->foreignId('job_position_id')
                ->nullable()
                ->constrained('job_positions')
                ->nullOnDelete();

            $table->string('job_title');

            $table->boolean('is_active')->default(true);

            // Audit
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
