<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;
    protected $table="_car";
 
    
    protected $fillable = [
        'BuyerName', 'AddressBuyer', 'DocumentBuyer', 'ImageBuyer', 'PhoneBuyer',
        'SellerName', 'AddressSeller', 'DocumentSeller', 'ImageSeller', 'PhoneSeller',
        'NoocaGaariga', 'Midabkiisa', 'SerialNo', 'price', 'QiimahaNootaayada','DateNotaayoCar', 'FirstWitnessName',
        'FirstWitnessPhone', 'firtsWitnessImage', 'SecondWitnessName', 'SecondWitnessPhone',
        'secondWitnessImage', 'ThirdWitnessName', 'ThirdWitnessPhone', 'thirdWitnessImage',
       
    ];

    //25
}
