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
        Schema::create('_damiinka', function (Blueprint $table) {
            $table->id();
            $table->integer("Tix");

            $table->string("DamiinName");
            $table->string("DamiinPhone");
            $table->enum("NoocaAqoonsiga", ["IDlambar", "Passportlambar"]);

            $table->string("Aqoonsi");
            $table->string("Address")->nullable();
            $table->string("City");
            $table->string("xaafadda")->nullable();
            $table->string("image")->nullable();

            $table->string("MacmiilName");

            $table->string("BankName");

            $table->enum("NoocaMaalgelinta", ["Muraabaxo", "QardulXasan", "Al-ikhlaas"]);
            $table->string("shaygaMuraabaxada")->nullable();
            $table->string('price');

            $table->string("LacagtiiAfsomali");
          
            $table->string("HaftadaBishii");
            $table->string("MuddadaMaalgelintaLaguBixinayo");

            $table->string('QiimahaNootaayada'); 
            $table->date("DateNotaayoDamiinka");



            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_damiinka');
    }
};
