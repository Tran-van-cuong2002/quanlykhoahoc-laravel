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
        Schema::table('enrollments', function (Blueprint $table) {
            // Thêm cột enrollment_date vào sau cột course_id
            $table->date('enrollment_date')->nullable()->after('course_id');
        });
    }

    public function down()
    {
        Schema::table('enrollments', function (Blueprint $table) {
            // Xóa cột nếu lỡ có rollback
            $table->dropColumn('enrollment_date');
        });
    }
};
