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
    Schema::table('questions', function (Blueprint $table) {
        $table->dropColumn([
            'opsi_a',
            'opsi_b',
            'opsi_c',
            'opsi_d',
            'jawaban_benar'
        ]);

        $table->string('tipe')->after('pertanyaan');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down()
{
    Schema::table('questions', function (Blueprint $table) {
        $table->string('opsi_a');
        $table->string('opsi_b');
        $table->string('opsi_c');
        $table->string('opsi_d');
        $table->string('jawaban_benar');
        $table->dropColumn('tipe');
    });
}
};
