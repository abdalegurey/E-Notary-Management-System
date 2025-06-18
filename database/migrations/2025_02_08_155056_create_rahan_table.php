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
        Schema::create('rahan', function (Blueprint $table) {
            $table->id();

            $table->integer("Tix");
            $table->string("darafkaKoowaad");
            $table->string("MatalahaDarafkaKowaad");
            $table->string("TitlekaMatalahaDarafkaKowaad")->nullable();
            $table->string("sawirkaTitlekaMatalahaDarafkoowaad")->nullable();

           
            $table->string("MatalahaDarafkalabaad");
            $table->string("TitlekaMatalahaDarafkalabaad")->nullable();;
            $table->string("sawirkaTitlekaMatalahaDarafkalabaad")->nullable();

            $table->string("QiimahaMaalgelinta");

            $table->string("address");
            $table->string("NoocaHantida");
            $table->string("MeeshAyKuYaallaan");
            $table->string("Cabbirkeeda");
            $table->string("GuriNumber");
            $table->string("Mulkiyadda");
            $table->string("QiimahaDhismaha");

            $table->string('QiimahaNootaayada');  
            $table->date("DateNotaayoRahan");
        
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rahan');
    }
};
