<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('lessons', function (Blueprint $table) {
        $table->enum('type', ['video', 'slide'])->default('video')->after('content'); // Loại bài học
        $table->string('document_path')->nullable()->after('video_url'); // Đường dẫn file Slide
    });
}

public function down()
{
    Schema::table('lessons', function (Blueprint $table) {
        $table->dropColumn(['type', 'document_path']);
    });
}
};
