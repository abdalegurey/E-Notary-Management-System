<x-app-layout>
<x-section>
  

  <header>
          <h2 class="text-lg font-medium text-gray-900">
              Add New Car
             
          </h2>
  
          <p class="mt-1 text-sm text-gray-600">
            
          
          
          </p>
      </header>

      <form method="post" action="{{ route('admin.cars.store') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Buyer Section -->
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <h1 class="text-2xl font-semibold mb-4 text-blue-600">Qebta Buyer</h1>

            <div class="mb-4">
                <x-input-label for="Tix" :value="__('Tix')" />
                <x-text-input id="Tix" name="Tix" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('Tix') }}" />
                <x-input-error class="mt-2" :messages="$errors->get('Tix')" />
            </div>


            <div class="mb-4">
                <x-input-label for="BuyerName" :value="__('Buyer Name')" />
                <x-text-input id="BuyerName" name="BuyerName" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('BuyerName') }}" />
                <x-input-error class="mt-2" :messages="$errors->get('BuyerName')" />
            </div>

            <div class="mb-4">
                <x-input-label for="AddressBuyer" :value="__('Address Buyer')" />
                <x-text-input id="AddressBuyer" name="AddressBuyer" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('AddressBuyer') }}" />
                <x-input-error class="mt-2" :messages="$errors->get('AddressBuyer')" />
            </div>

            <div class="mb-4">
                <x-input-label for="DocumentBuyer" :value="__('Passport Buyer')" />
                <x-text-input id="DocumentBuyer" name="DocumentBuyer" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('DocumentBuyer') }}" />
                <x-input-error class="mt-2" :messages="$errors->get('DocumentBuyer')" />
            </div>

            <div class="mb-4">
                <x-input-label for="ImageBuyer" :value="__('Image Buyer(Optional)')" />
                <x-text-input id="ImageBuyer" name="ImageBuyer" type="file" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('ImageBuyer') }}" />
                <x-input-error class="mt-2" :messages="$errors->get('ImageBuyer')" />
            </div>

            <div class="mb-4">
                <x-input-label for="PhoneBuyer" :value="__('Phone Buyer')" />
                <x-text-input id="PhoneBuyer" name="PhoneBuyer" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('PhoneBuyer') }}" />
                <x-input-error class="mt-2" :messages="$errors->get('PhoneBuyer')" />
            </div>
        </div>

        <!-- Seller Section -->
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <h1 class="text-2xl font-semibold mb-4 text-blue-600">Qebta Seller</h1>

            <div class="mb-4">
                <x-input-label for="SellerName" :value="__('Seller Name')" />
                <x-text-input id="SellerName" name="SellerName" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('SellerName') }}" />
                <x-input-error class="mt-2" :messages="$errors->get('SellerName')" />
            </div>

            <div class="mb-4">
                <x-input-label for="AddressSeller" :value="__('Address Seller')" />
                <x-text-input id="AddressSeller" name="AddressSeller" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('AddressSeller') }}" />
                <x-input-error class="mt-2" :messages="$errors->get('AddressSeller')" />
            </div>

            <div class="mb-4">
                <x-input-label for="DocumentSeller" :value="__('Passport Seller')" />
                <x-text-input id="DocumentSeller" name="DocumentSeller" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('DocumentSeller') }}" />
                <x-input-error class="mt-2" :messages="$errors->get('DocumentSeller')" />
            </div>

            <div class="mb-4">
                <x-input-label for="ImageSeller" :value="__('Image Seller(Optional)')" />
                <x-text-input id="ImageSeller" name="ImageSeller" type="file" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('ImageSeller') }}" />
                <x-input-error class="mt-2" :messages="$errors->get('ImageSeller')" />
            </div>

            <div class="mb-4">
                <x-input-label for="PhoneSeller" :value="__('Phone Seller')" />
                <x-text-input id="PhoneSeller" name="PhoneSeller" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('PhoneSeller') }}" />
                <x-input-error class="mt-2" :messages="$errors->get('PhoneSeller')" />
            </div>
        </div>

    </div>

    <!-- Car Information Section -->
    <div class="bg-white p-6 rounded-lg shadow-lg mt-6">
        <h1 class="text-2xl font-semibold mb-4 text-blue-600">Qeybta Xogta Gaariga</h1>

        <div class="mb-4">
            <x-input-label for="NoocaGaariga" :value="__('Nooca Gaariga')" />
            <x-text-input id="NoocaGaariga" name="NoocaGaariga" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('NoocaGaariga') }}" />
            <x-input-error class="mt-2" :messages="$errors->get('NoocaGaariga')" />
        </div>
         <div class="mb-4">
            <x-input-label for="Sanadka" :value="__('Sanadka')" />
            <x-text-input id="Sanadka" name="Sanadka" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('Sanadka') }}" />
            <x-input-error class="mt-2" :messages="$errors->get('Sanadka')" />
        </div>

         <div class="mb-4">
            <x-input-label for="color" :value="__('color')" />
            <x-text-input id="color" name="color" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('color') }}" />
            <x-input-error class="mt-2" :messages="$errors->get('color')" />
        </div>

        <div class="mb-4">
            <x-input-label for="Midabkiisa" :value="__('Midabkiisa')" />
            <x-text-input id="Midabkiisa" name="Midabkiisa" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('Midabkiisa') }}" />
            <x-input-error class="mt-2" :messages="$errors->get('Midabkiisa')" />
        </div>

        <div class="mb-4">
            <x-input-label for="SerialNo" :value="__('SerialNo')" />
            <x-text-input id="SerialNo" name="SerialNo" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('SerialNo') }}" />
            <x-input-error class="mt-2" :messages="$errors->get('SerialNo')" />
        </div>

        <div class="mb-4">
            <x-input-label for="price" :value="__('Price')" />
            <x-text-input id="price" name="price" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('price') }}" />
            <x-input-error class="mt-2" :messages="$errors->get('price')" />
        </div>

        <div class="mb-4">
            <x-input-label for="LacagtiiAfsomali" :value="__('LacagtiiAfsomali')" />
            <x-text-input id="LacagtiiAfsomali" name="LacagtiiAfsomali" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('LacagtiiAfsomali') }}" />
            <x-input-error class="mt-2" :messages="$errors->get('LacagtiiAfsomali')" />
        </div>
    </div>

    <!-- Dammiinka Section -->
    <div class="bg-white p-8 rounded-lg shadow-lg mt-6">
        <h1 class="text-2xl font-semibold mb-4 text-blue-600">Xogta Nootaayada</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            

            <div class="w-full md:w-80">
                <x-input-label for="QiimahaNootaayada" :value="__('QiimahaNootaayada')" />
                <x-text-input id="QiimahaNootaayada" name="QiimahaNootaayada" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('QiimahaNootaayada') }}" />
                <x-input-error class="mt-2" :messages="$errors->get('QiimahaNootaayada')" />
            </div>

            <div class="w-full md:w-80">
                <x-input-label for="DateNotaayoCar" :value="__('DateNotaayoCar')" />
                <x-text-input id="DateNotaayoCar" name="DateNotaayoCar" type="date" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('DateNotaayoCar') }}" />
                <x-input-error class="mt-2" :messages="$errors->get('DateNotaayoCar')" />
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
        <x-input-label for="FirstWitnessName" :value="__('Name')" />
        <x-text-input id="FirstWitnessName" name="oneWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('oneWitnessName') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessName')" />
    </div>
    <div>
        <x-input-label for="oneWitnessPhone" :value="__('Phone')" />
        <x-text-input id="oneWitnessPhone" name="oneWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('oneWitnessPhone') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="FirtsWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="oneWitnessImage" name="oneWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('oneWitnessImage') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessImage')" />
    </div>
    <div>
        <x-input-label for="oneWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="oneWitnessAddress" name="oneWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('oneWitnessAddress') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="oneWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="oneWitnessDocument" name="oneWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('oneWitnessDocument') }}" />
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
        <x-text-input id="twoWitnessName" name="twoWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('twoWitnessName') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessName')" />
    </div>
    <div>
        <x-input-label for="twoWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="twoWitnessPhone" name="twoWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('twoWitnessPhone') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="twoWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="twoWitnessImage" name="twoWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('twoWitnessImage') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessImage')" />
    </div>
    <div>
        <x-input-label for="twoWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="twoWitnessAddress" name="twoWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('twoWitnessAddress') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="twoWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="twoWitnessDocument" name="twoWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('twoWitnessDocument') }}" />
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
        <x-text-input id="threeWitnessName" name="threeWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('threeWitnessName') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessName')" />
    </div>
    <div>
        <x-input-label for="threeWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="threeWitnessPhone" name="threeWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('threeWitnessPhone') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="threeWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="threeWitnessImage" name="threeWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('threeWitnessImage') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessImage')" />
    </div>
    <div>
        <x-input-label for="threeWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="threeWitnessAddress" name="threeWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('threeWitnessAddress') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="threeWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="threeWitnessDocument" name="threeWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('threeWitnessDocument') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessDocument')" />
    </div>
</div>
</div>

<div>
<h2 class="text-xl font-medium mb-4 text-blue-500">Markhaatiga Afaraad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="fourWitnessName" :value="__('Name(Optional)')" />
        <x-text-input id="fourWitnessName" name="fourWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('fourWitnessName') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessName')" />
    </div>
    <div>
        <x-input-label for="fourWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="fourWitnessPhone" name="fourWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('fourWitnessPhone') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="fourWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="fourWitnessImage" name="fourWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('fourWitnessImage') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessImage')" />
    </div>
    <div>
        <x-input-label for="fourWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="fourWitnessAddress" name="fourWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('fourWitnessAddress') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="fourWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="fourWitnessDocument" name="fourWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('fourWitnessDocument') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessDocument')" />
    </div>
</div>
</div>

<div>
<h2 class="text-xl font-medium mb-4 text-blue-500">Markhaatiga Shanaad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="fiveWitnessName" :value="__('Name(Optional)')" />
        <x-text-input id="fiveWitnessName" name="fiveWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('fiveWitnessName') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessName')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="fiveWitnessPhone" name="fiveWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('fiveWitnessPhone') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="fiveWitnessImage" name="fiveWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('fiveWitnessImage') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessImage')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="fiveWitnessAddress" name="fiveWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('fiveWitnessAddress') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessDocument" :value="__('passport(Optional)')" />
        <x-text-input id="fiveWitnessDocument" name="fiveWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ old('fiveWitnessDocument') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessDocument')" />
    </div>
</div>
</div>
</div>
</div>





    <div class="mt-6 text-center">
    <x-primary-button class="mt-5 w-full text-center">{{ __('Save') }}</x-primary-button>

    </div>
</form>






      </x-section>
</x-app-layout>