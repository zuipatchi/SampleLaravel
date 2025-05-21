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
        // 手順の文字数を255文字以下に制限
        // 備考の文字数を255文字以下に制限
        Schema::table('trn_task_detail', function (Blueprint $table) {
            $table->string('procedure', 255)->nullable()->change();
            $table->string('comment', 255)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
