<x-app-layout>
<x-section>
  

  <header>
          <h2 class="text-lg font-medium text-gray-900">
           Edit House
             
          </h2>
  
          <p class="mt-1 text-sm text-gray-600">
            
          
          
          </p>
      </header>

      <form method="post" action="{{route("admin.Houses.update",    $house->id)}}" class="mt-6 space-y-6" enctype="multipart/form-data">
      @method('PATCH')
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Buyer Section -->
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <h1 class="text-2xl font-semibold mb-4 text-blue-600">Qebta Buyer</h1>
            <div class="mb-4">
                <x-input-label for="Tix" :value="__('Tix')" />
                <x-text-input id="Tix" name="Tix" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->Tix }}" />
                <x-input-error class="mt-2" :messages="$errors->get('Tix')" />
            </div>

            <div class="mb-4">
                <x-input-label for="BuyerName" :value="__('Buyer Name')" />
                <x-text-input id="BuyerName" name="BuyerName" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{    $house->BuyerName }}" />
                <x-input-error class="mt-2" :messages="$errors->get('BuyerName')" />
            </div>

            <div class="mb-4">
                <x-input-label for="AddressBuyer" :value="__('Address Buyer')" />
                <x-text-input id="AddressBuyer" name="AddressBuyer" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{    $house->AddressBuyer }}" />
                <x-input-error class="mt-2" :messages="$errors->get('AddressBuyer')" />
            </div>

            <div class="mb-4">
                <x-input-label for="DocumentBuyer" :value="__('Passport Buyer')" />
                <x-text-input id="DocumentBuyer" name="DocumentBuyer" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{    $house->DocumentBuyer }}" />
                <x-input-error class="mt-2" :messages="$errors->get('DocumentBuyer')" />
            </div>

            <div class="mb-4">
                <x-input-label for="ImageBuyer" :value="__('Image Buyer')" />
                <x-text-input id="ImageBuyer" name="ImageBuyer" type="file" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{    $house->ImageBuyer }}" />
                <x-input-error class="mt-2" :messages="$errors->get('ImageBuyer')" />
            </div>

            <div class="mb-4">
                <x-input-label for="PhoneBuyer" :value="__('Phone Buyer')" />
                <x-text-input id="PhoneBuyer" name="PhoneBuyer" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{    $house->PhoneBuyer}}" />
                <x-input-error class="mt-2" :messages="$errors->get('PhoneBuyer')" />
            </div>
        </div>

        <!-- Seller Section -->
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <h1 class="text-2xl font-semibold mb-4 text-blue-600">Qebta Seller</h1>

            <div class="mb-4">
                <x-input-label for="SellerName" :value="__('Seller Name')" />
                <x-text-input id="SellerName" name="SellerName" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{    $house->SellerName }}" />
                <x-input-error class="mt-2" :messages="$errors->get('SellerName')" />
            </div>

            <div class="mb-4">
                <x-input-label for="AddressSeller" :value="__('Address Seller')" />
                <x-text-input id="AddressSeller" name="AddressSeller" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{    $house->AddressSeller }}" />
                <x-input-error class="mt-2" :messages="$errors->get('AddressSeller')" />
            </div>

            <div class="mb-4">
                <x-input-label for="DocumentSeller" :value="__('Passport Seller')" />
                <x-text-input id="DocumentSeller" name="DocumentSeller" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{    $house->DocumentSeller }}" />
                <x-input-error class="mt-2" :messages="$errors->get('DocumentSeller')" />
            </div>

            <div class="mb-4">
                <x-input-label for="ImageSeller" :value="__('Image Seller')" />
                <x-text-input id="ImageSeller" name="ImageSeller" type="file" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{    $house->ImageSeller }}" />
                <x-input-error class="mt-2" :messages="$errors->get('ImageSeller')" />
            </div>

            <div class="mb-4">
                <x-input-label for="PhoneSeller" :value="__('Phone Seller')" />
                <x-text-input id="PhoneSeller" name="PhoneSeller" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{    $house->PhoneSeller }}" />
                <x-input-error class="mt-2" :messages="$errors->get('PhoneSeller')" />
            </div>
        </div>

    </div>

    <!-- Car Information Section -->
    <div class="bg-white p-6 rounded-lg shadow-lg mt-6">
        <h1 class="text-2xl font-semibold mb-4 text-blue-600">Qeybta Xogta Guriga</h1>

        <div class="mb-4">
            <x-input-label for="AdressGuriga" :value="__('AdressGuriga')" />
            <x-text-input id="AdressGuriga" name="AdressGuriga" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{    $house->AdressGuriga }}" />
            <x-input-error class="mt-2" :messages="$errors->get('AdressGuriga')" />
        </div>

         <div class="mb-4">
            <x-input-label for="laanta" :value="__('laanta(Optional)')" />
            <x-text-input id="laanta" name="laanta" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{$house->laanta }}" />
            <x-input-error class="mt-2" :messages="$errors->get('laanta')" />
        </div>

         <div class="mb-4">
            <x-input-label for="Description" :value="__('Description(Optional)')" />
            <x-text-input id="Description" name="Description" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->Description }}" />
            <x-input-error class="mt-2" :messages="$errors->get('Description')" />
        </div>

         <div class="mb-4">
            <x-input-label for="Degmada" :value="__('Degmada(Optional)')" />
            <x-text-input id="Degmada" name="Degmada" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->Degmada }}" />
            <x-input-error class="mt-2" :messages="$errors->get('Degmada')" />
        </div>

        <div class="mb-4">
            <x-input-label for="width" :value="__('width')" />
            <x-text-input id="width" name="width" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{    $house->width }}" />
            <x-input-error class="mt-2" :messages="$errors->get('width')" />
        </div>

        <div class="mb-4">
            <x-input-label for="length" :value="__('length')" />
            <x-text-input id="length" name="length" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{    $house->length }}" />
            <x-input-error class="mt-2" :messages="$errors->get('length')" />
        </div>

      
        <div class="mb-4">
            <x-input-label for="QiimahaGuriga" :value="__('QiimahaGuriga')" />
            <x-text-input id="QiimahaGuriga" name="QiimahaGuriga" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{    $house->QiimahaGuriga }}" />
            <x-input-error class="mt-2" :messages="$errors->get('QiimahaGuriga')" />
        </div>
        <div class="mb-4">
            <x-input-label for="LacagtiiAfsomali" :value="__('LacagtiiAfsomali')" />
            <x-text-input id="LacagtiiAfsomali" name="LacagtiiAfsomali" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->LacagtiiAfsomali }}" />
            <x-input-error class="mt-2" :messages="$errors->get('LacagtiiAfsomali')" />
        </div>

        <div class="mb-4">
            <x-input-label for="qolalka" :value="__('qolalka')" />
            <x-text-input id="qolalka" name="qolalka" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{    $house->qolalka }}" />
            <x-input-error class="mt-2" :messages="$errors->get('qolalka')" />
        </div>

        <div class="mb-4">
            <x-input-label for="suuliyaasha" :value="__('suuliyaasha')" />
            <x-text-input id="suuliyaasha" name="suuliyaasha" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{    $house->suuliyaasha }}" />
            <x-input-error class="mt-2" :messages="$errors->get('suuliyaasha')" />
        </div>

        <div class="mb-4">
            <x-input-label for="jikooyinka" :value="__('jikooyinka')" />
            <x-text-input id="jikooyinka" name="jikooyinka" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{    $house->jikooyinka }}" />
            <x-input-error class="mt-2" :messages="$errors->get('jikooyinka')" />
        </div>
        <div class="mb-4">

        <div class="mb-4">
    <select name="Deyr" class="p-2 block rounded mt-2 w-full text-slate-500">
        <option value="">Choose Deyr</option>
        <option value="Yes" {{$house->Deyr==='Yes' ? 'selected' : ""}}>Yes</option>
        <option value="No" {{$house->Deyr==='No' ? 'selected' : ""}}>No</option>
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('Deyr')" />
</div>


                    <div class="mb-4">
            <x-input-label for="Superlogo" :value="__('Superlogo(Optional)')" />
            <x-text-input id="Superlogo" name="Superlogo" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{    $house->Superlogo }}" />
            <x-input-error class="mt-2" :messages="$errors->get('Superlogo')" />
        </div>  

        <h1 class="text-2xl font-semibold mb-4 text-blue-600">Sohdimaha Dhulka</h1>

<div class="mb-4">
    <x-input-label for="east" :value="__('Beri')" />
    <x-text-input id="east" name="east" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{  $house->east}}" />
    <x-input-error class="mt-2" :messages="$errors->get('east')" />
</div>

<div class="mb-4">
    <x-input-label for="north" :value="__('Waqooyi')" />
    <x-text-input id="north" name="north" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{  $house->north }}" />
    <x-input-error class="mt-2" :messages="$errors->get('north')" />
</div>

<div class="mb-4">
    <x-input-label for="west" :value="__('Galbeed')" />
    <x-text-input id="west" name="west" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{  $house->west}}" />
    <x-input-error class="mt-2" :messages="$errors->get('west')" />
</div>

<div class="mb-4">
            <x-input-label for="south" :value="__('Koonfur')" />
            <x-text-input id="south" name="south" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{  $house->south }}" />
            <x-input-error class="mt-2" :messages="$errors->get('south')" />
        </div>
    </div>

    <!-- Dammiinka Section -->
    <div class="bg-white p-8 rounded-lg shadow-lg mt-6">
        <h1 class="text-2xl font-semibold mb-4 text-blue-600">Xogta Nootaayada</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            

            <div class="w-full md:w-80">
                <x-input-label for="QiimahaNootaayada" :value="__('QiimahaNootaayada')" />
                <x-text-input id="QiimahaNootaayada" name="QiimahaNootaayada" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{    $house->QiimahaNootaayada }}" />
                <x-input-error class="mt-2" :messages="$errors->get('QiimahaNootaayada')" />
            </div>

            <div class="w-full md:w-80">
                <x-input-label for="DateNotaayoHouses" :value="__('DateNotaayoHouses')" />
                <x-text-input id="DateNotaayoHouses" name="DateNotaayoHouses" type="date" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{    $house->DateNotaayoHouses }}" />
                <x-input-error class="mt-2" :messages="$errors->get('DateNotaayoHouses')" />
            </div>
        </div>
    </div>

    <!-- Witness Section -->
    <!-- Witness Section -->
    <h1 class="text-2xl font-semibold mt-12 mb-6 text-blue-600 ">Qeybta Markhaatiyaasha</h1>

<!-- Section -->


<!-- Witness Sections Placeholder -->
<div id="witnessContainer">
 
<div class="mb-12">

<x-input-error class="mt-2" :messages="$errors->get('NumberkaMarkhaatiyaasha')" />
<h2 class="text-xl font-medium mb-4 text-blue-500">Markhaatiga Koowaad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="FirstWitnessName" :value="__(' Name')" />
        <x-text-input id="FirstWitnessName" name="oneWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->oneWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessName')" />
    </div>
    <div>
        <x-input-label for="oneWitnessPhone" :value="__('Phone')" />
        <x-text-input id="oneWitnessPhone" name="oneWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->oneWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="FirtsWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="oneWitnessImage" name="oneWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->oneWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessImage')" />
    </div>
    <div>
        <x-input-label for="oneWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="oneWitnessAddress" name="oneWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->oneWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="oneWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="oneWitnessDocument" name="oneWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->oneWitnessDocument }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessDocument')" />
    </div>
</div>
</div>

<!-- Second Witness Section -->
<div class="mb-12">
<h2 class="text-xl font-medium mb-4 text-blue-500">Markhaatiga Labaad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="twoWitnessName" :value="__(' Name(Optional)')" />
        <x-text-input id="twoWitnessName" name="twoWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{$house->twoWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessName')" />
    </div>
    <div>
        <x-input-label for="twoWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="twoWitnessPhone" name="twoWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{$house->twoWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="twoWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="twoWitnessImage" name="twoWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{$house->twoWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessImage')" />
    </div>
    <div>
        <x-input-label for="twoWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="twoWitnessAddress" name="twoWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{$house->twoWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="twoWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="twoWitnessDocument" name="twoWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{$house->twoWitnessDocument }}" />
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
        <x-text-input id="threeWitnessName" name="threeWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->threeWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessName')" />
    </div>
    <div>
        <x-input-label for="threeWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="threeWitnessPhone" name="threeWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->threeWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="threeWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="threeWitnessImage" name="threeWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->threeWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessImage')" />
    </div>
    <div>
        <x-input-label for="threeWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="threeWitnessAddress" name="threeWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->threeWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="threeWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="threeWitnessDocument" name="threeWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->threeWitnessDocument }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessDocument')" />
    </div>
</div>
</div>

<div>
<h2 class="text-xl font-medium mb-4 text-blue-500">Markhaatiga Afaraad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="fourWitnessName" :value="__('Name(Optional)')" />
        <x-text-input id="fourWitnessName" name="fourWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->fourWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessName')" />
    </div>
    <div>
        <x-input-label for="fourWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="fourWitnessPhone" name="fourWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->fourWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="fourWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="fourWitnessImage" name="fourWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->fourWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessImage')" />
    </div>
    <div>
        <x-input-label for="fourWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="fourWitnessAddress" name="fourWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->fourWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="fourWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="fourWitnessDocument" name="fourWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->fourWitnessDocument }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessDocument')" />
    </div>
</div>
</div>

<div>
<h2 class="text-xl font-medium mb-4 text-blue-500">Markhaatiga Shanaad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="fiveWitnessName" :value="__('Name(Optional)')" />
        <x-text-input id="fiveWitnessName" name="fiveWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->fiveWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessName')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="fiveWitnessPhone" name="fiveWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->fiveWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="fiveWitnessImage" name="fiveWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->fiveWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessImage')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="fiveWitnessAddress" name="fiveWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->fiveWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="fiveWitnessDocument" name="fiveWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $house->fiveWitnessDocument }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessDocument')" />
    </div>
</div>
</div>
</div>

    <div class="mt-6 text-center">
    <x-primary-button class="mt-5 w-full text-center">{{ __('Update') }}</x-primary-button>

    </div>
</form>



    
      </x-section>
</x-app-layout>