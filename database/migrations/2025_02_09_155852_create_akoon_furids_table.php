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
        Schema::create('akoon_furids', function (Blueprint $table) {
            $table->id();
            $table->integer("Tix");
            $table->string("ShaqsigaLoofurayo");
            $table->string("sawirkashaqsigaLoofurayo")->nullable();;
            $table->string("BankName");
            $table->string("Address");

            $table->string("MagacaAkoonkaLaguqorayo");

            $table->string("oneRemoveName");
            $table->string("oneRemovePhone");
            $table->string("oneRemoveImage")->nullable();

            $table->string("twoRemoveName");
            $table->string("twoRemovePhone");
            $table->string("twoRemoveImage")->nullable();

            $table->string("threeRemoveName")->nullable();
            $table->string("threeRemovePhone")->nullable();
            $table->string("threeRemoveImage")->nullable();;
            $table->string("fourRemoveName")->nullable();
            $table->string("fourRemovePhone")->nullable();
            $table->string("fourRemoveImage")->nullable();;
            $table->string("fiveRemoveName")->nullable();;

            $table->string("fiveRemovePhone")->nullable();;
            $table->string("fiveRemoveImage")->nullable();;

            $table->string('QiimahaNootaayada');  
            $table->date("DateNotaayoAkoonFurid");





            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('akoon_furids');
    }
};
