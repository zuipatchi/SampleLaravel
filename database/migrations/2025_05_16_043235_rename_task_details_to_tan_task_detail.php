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
        Schema::table('trn_task_detail', function (Blueprint $table) {
            Schema::rename('task_details', 'trn_task_detail');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trn_task_detail', function (Blueprint $table) {
            Schema::rename('trn_task_detail', 'task_details');
        });
    }
};
