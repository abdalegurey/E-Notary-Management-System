<x-app-layout>
<x-section>
  

  <header>
          <h2 class="text-lg font-medium text-gray-900">
              Add New kaar
             
          </h2>
  
          <p class="mt-1 text-sm text-gray-600">
            
          
          
          </p>
      </header>

     
      <form method="post" action="{{route("admin.kaar.update", $kaar->id)}}" class="mt-6 space-y-6 p-6 bg-white shadow-lg rounded-lg" enctype="multipart/form-data">
      @method("PATCH")
      @csrf
   

    <h1 class="text-2xl font-semibold text-blue-600 border-b pb-2">Qebta Buyer</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="mb-4">
                <x-input-label for="Tix" :value="__('Tix')" />
                <x-text-input id="Tix" name="Tix" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->Tix }}" />
                <x-input-error class="mt-2" :messages="$errors->get('Tix')" />
            </div>
        <div>
            <x-input-label for="BuyerName" :value="__('Iibiyaha Magiciisa')" />
            <x-text-input id="BuyerName" name="BuyerName" type="text" class="w-full" value="{{ $kaar->BuyerName }}" />
            <x-input-error :messages="$errors->get('BuyerName')" />
        </div>

        <div>
            <x-input-label for="PhoneBuyer" :value="__('Iibiyaha Numberkiisa')" />
            <x-text-input id="PhoneBuyer" name="PhoneBuyer" type="text" class="w-full" value="{{  $kaar->PhoneBuyer }}" />
            <x-input-error :messages="$errors->get('PhoneBuyer')" />
        </div>

        <div>
            <x-input-label for="ImageBuyer" :value="__('Iibiyaha sawirkiis (Optional)')" />
            <x-text-input id="ImageBuyer" name="ImageBuyer" type="file" class="w-full" value="{{  $kaar->ImageBuyer }}" />
            <x-input-error :messages="$errors->get('ImageBuyer')" />
        </div>
    </div>

    <h1 class="text-2xl font-semibold text-blue-600 border-b pb-2">Qebta Seller</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label for="SellerName" :value="__('La wareegaha magiciisa')" />
            <x-text-input id="SellerName" name="SellerName" type="text" class="w-full" value="{{  $kaar->SellerName }}" />
            <x-input-error :messages="$errors->get('SellerName')" />
        </div>

        <div>
            <x-input-label for="ImageSeller" :value="__('La wareegaha Sawirkiisa (Optional)')" />
            <x-text-input id="ImageSeller" name="ImageSeller" type="file" class="w-full" value="{{ $kaar->ImageSeller }}" />
            <x-input-error :messages="$errors->get('ImageSeller')" />
        </div>
    </div>

    <!-- <div class="mb-4">
        <x-input-label for="Type" :value="__('Nooca')" />
        <select name="Type" class="w-full border rounded-lg p-2">
            <option value="" selected>Choose Type</option>
            <option value="Gabar" {{$kaar->Type==='Gabar' ? 'selected' : ""}}>Gabar</option>
            <option value="Nin"{{$kaar->Type==='Nin' ? 'selected' : ""}}>Nin</option>
        </select>
        <x-input-error :messages="$errors->get('Type')" />
    </div> -->

    <h1 class="text-2xl font-semibold text-blue-600 border-b pb-2">Xogta Kaarka</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label for="shirkaddaKaarka" :value="__('Shirkadda Kaarka')" />
            <x-text-input id="shirkaddaKaarka" name="shirkaddaKaarka" type="text" class="w-full" value="{{ $kaar->shirkaddaKaarka }}" />
            <x-input-error :messages="$errors->get('shirkaddaKaarka')" />
        </div>

        <div>
            <x-input-label for="shirkaddaKaarNumber" :value="__('Numberka kaarka')" />
            <x-text-input id="shirkaddaKaarNumber" name="shirkaddaKaarNumber" type="text" class="w-full" value="{{ $kaar->shirkaddaKaarNumber }}" />
            <x-input-error :messages="$errors->get('shirkaddaKaarNumber')" />
        </div>

        <div>
            <x-input-label for="shirkaddaKaarAddress" :value="__('Magaalada')" />
            <x-text-input id="shirkaddaKaarAddress" name="shirkaddaKaarAddress" type="text" class="w-full" value="{{$kaar->shirkaddaKaarAddress }}" />
            <x-input-error :messages="$errors->get('shirkaddaKaarAddress')" />
        </div>

        <div>
            <x-input-label for="NoocaKeydka" :value="__('NoocaKeydka')" />
            <x-text-input id="NoocaKeydka" name="NoocaKeydka" type="text" class="w-full" value="{{ $kaar->NoocaKeydka }}" />
            <x-input-error :messages="$errors->get('NoocaKeydka')" />
        </div>
    </div>

    <h1 class="text-2xl font-semibold mt-12 mb-6 text-blue-600 ">Qeybta Markhaatiyaasha</h1>

<!--  Section -->


<!-- Witness Sections Placeholder -->
<div id="witnessContainer">
 
<div class="mb-12">

<x-input-error class="mt-2" :messages="$errors->get('NumberkaMarkhaatiyaasha')" />
<h2 class="text-xl font-medium mb-4 text-blue-500">Markhaatiga Koowaad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="FirstWitnessName" :value="__('Name')" />
        <x-text-input id="FirstWitnessName" name="oneWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->oneWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessName')" />
    </div>
    <div>
        <x-input-label for="oneWitnessPhone" :value="__(' Phone')" />
        <x-text-input id="oneWitnessPhone" name="oneWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->oneWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="FirtsWitnessImage" :value="__(' Image(Optional)')" />
        <x-text-input id="oneWitnessImage" name="oneWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->oneWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessImage')" />
    </div>
    <div>
        <x-input-label for="oneWitnessAddress" :value="__(' Address(Optional)')" />
        <x-text-input id="oneWitnessAddress" name="oneWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->oneWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="oneWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="oneWitnessDocument" name="oneWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->oneWitnessDocument }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessDocument')" />
    </div>
</div>
</div>

<!-- Second Witness Section -->
<div class="mb-12">
<h2 class="text-xl font-medium mb-4 text-blue-500">Markhaatiga Labaad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="twoWitnessName" :value="__('Name(Optional)')" />
        <x-text-input id="twoWitnessName" name="twoWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->twoWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessName')" />
    </div>
    <div>
        <x-input-label for="twoWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="twoWitnessPhone" name="twoWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->twoWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="twoWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="twoWitnessImage" name="twoWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->twoWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessImage')" />
    </div>
    <div>
        <x-input-label for="twoWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="twoWitnessAddress" name="twoWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->twoWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="twoWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="twoWitnessDocument" name="twoWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->twoWitnessDocument }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessDocument')" />
    </div>
</div>
</div>

<!-- Third Witness Section -->
<div>
<h2 class="text-xl font-medium mb-4 text-blue-500">Markhaatiga Saddexaad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="threeWitnessName" :value="__('Name(Optional)')" />
        <x-text-input id="threeWitnessName" name="threeWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->threeWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessName')" />
    </div>
    <div>
        <x-input-label for="threeWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="threeWitnessPhone" name="threeWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->threeWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="threeWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="threeWitnessImage" name="threeWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->threeWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessImage')" />
    </div>
    <div>
        <x-input-label for="threeWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="threeWitnessAddress" name="threeWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->threeWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="threeWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="threeWitnessDocument" name="threeWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->threeWitnessDocument }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessDocument')" />
    </div>
</div>
</div>

<div>
<h2 class="text-xl font-medium mb-4 text-blue-500">Markhaatiga Afaraad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="fourWitnessName" :value="__('Name(Optional)')" />
        <x-text-input id="fourWitnessName" name="fourWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->fourWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessName')" />
    </div>
    <div>
        <x-input-label for="fourWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="fourWitnessPhone" name="fourWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->fourWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="fourWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="fourWitnessImage" name="fourWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->fourWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessImage')" />
    </div>
    <div>
        <x-input-label for="fourWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="fourWitnessAddress" name="fourWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->fourWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="fourWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="fourWitnessDocument" name="fourWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->fourWitnessDocument }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessDocument')" />
    </div>
</div>
</div>

<div>
<h2 class="text-xl font-medium mb-4 text-blue-500">Markhaatiga Shanaad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="fiveWitnessName" :value="__('Name(Optional)')" />
        <x-text-input id="fiveWitnessName" name="fiveWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->fiveWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessName')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="fiveWitnessPhone" name="fiveWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->fiveWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="fiveWitnessImage" name="fiveWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->fiveWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessImage')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="fiveWitnessAddress" name="fiveWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->fiveWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="fiveWitnessDocument" name="fiveWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $kaar->fiveWitnessDocument }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessDocument')" />
    </div>
</div>
</div>
</div>

    <h1 class="text-2xl font-semibold mb-4 text-blue-600">Xogta Nootaayada</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label for="QiimahaNootaayada" :value="__('Qiimaha Nootaayada')" />
            <x-text-input id="QiimahaNootaayada" name="QiimahaNootaayada" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-sm focus:ring-blue-400" value="{{ $kaar->QiimahaNootaayada }}" />
            <x-input-error :messages="$errors->get('QiimahaNootaayada')" />
        </div>

        <div>
            <x-input-label for="DateNotaayokaar" :value="__('Taariikhda Nootaayada')" />
            <x-text-input id="DateNotaayokaar" name="DateNotaayokaar" type="date" class="mt-1 block w-full p-3 border rounded-lg shadow-sm focus:ring-blue-400" value="{{ $kaar->DateNotaayokaar }}" />
            <x-input-error :messages="$errors->get('DateNotaayokaar')" />
        </div>
    </div>

    <div class="mt-6 text-center">
        <x-primary-button class="mt-5 w-full text-center">{{ __('Update') }}</x-primary-button>
    </div>





    </form>


      
    </x-section>
</x-app-layout>