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
        Schema::table('employees', function (Blueprint $table) {
            $table->foreignId('parent_id')->after('department_id')
                ->nullable()
                ->constrained('employees')
                ->nullOnDelete();

            $table->unsignedInteger('_lft')->after('parent_id');
            $table->unsignedInteger('_rgt')->after('_lft');

            $table->index(['_lft', '_rgt']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropIndex(['_lft', '_rgt']);

            $table->dropConstrainedForeignId('parent_id');

            $table->dropColumn(['_lft', '_rgt']);
        });
    }
};
