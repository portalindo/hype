<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeStatusUpdate2Pendapatan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pendapatan', function (Blueprint $table) {
            if (Schema::hasColumn('pendapatan', 'status')) {
                $table->dropColumn('status');
            }
        });
        Schema::table('pendapatan', function (Blueprint $table) {
            $table->enum('status',['upload_csv','permintaan_wd','tolak_wd','konfirmasi_wd','bukti_transfer','upload_pajak','selesai'])->nullable()->default('upload_csv')->after('bukti_wd');
        });

        Schema::table('withdraw_his', function (Blueprint $table) {
            if (Schema::hasColumn('withdraw_his', 'status')) {
                $table->dropColumn('status');
            }
        });
        Schema::table('withdraw_his', function (Blueprint $table) {
            if (!Schema::hasColumn('withdraw_his', 'status')) {
                $table->enum('status',['upload_csv','permintaan_wd','tolak_wd','konfirmasi_wd','bukti_transfer','upload_pajak','selesai'])->nullable()->default('upload_csv')->after('pendapatan_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
