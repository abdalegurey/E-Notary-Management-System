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
        Schema::create('wakaalad', function (Blueprint $table) {
            $table->id();
            $table->integer("Tix");
            $table->string('MagacaWakiishaha');
            $table->string('NumberkaWakiishaha');
            $table->string("sawirkaWakiishaha")->nullable();

            $table->string('MagacaWakiilka');
            $table->string('NumberkaWakiilka');

            $table->string("sawirkaWakiilka")->nullable();
            $table->enum("Type", ["Gabar", "Wiil", "Odey", "Maamo" ]);

            $table->string('BankName');
            $table->string('price');
            $table->string("LacagtiiAfsomali");  
            

            $table->string('QiimahaNootaayad');
              
            $table->date("DateNotaayoWakaalad");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wakaalad');
    }
};
