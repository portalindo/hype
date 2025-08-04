<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateParamKontrakTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('param_kontrak', function (Blueprint $table) {
            $table->id();

            // PT SWARA SELARAS SEJAHTERA
            $table->string('perusahaan',255);

            // Hype Music Publisher
            $table->string('label',100);

            // Image 
            $table->text('image')->nullable();

            // Jln. Karang Tengah Raya No.12A Lb.Bulus, Cilandak, Jakarta Selatan | DKJ
            // Jalan Karang Tengah Raya No. 12A, Kecamatan Cilandak, Lebak Bulus, Jakarta Selatan
            $table->string('alamat',200);

            // 085218481818
            $table->string('no_hp',20);

            // 12440
            $table->string('kode_pos',10);

            // YOGA PRATAMA S.kom
            $table->string('pemilik',255);

            // hypemusicenterprise@gmail.com
            $table->string('email',255);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('param_kontrak');
    }
}
