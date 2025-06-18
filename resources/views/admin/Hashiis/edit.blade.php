<x-app-layout>
<x-section>
  

  <header>
          <h2 class="text-lg font-medium text-gray-900">
              Add New Hashiis
             
          </h2>
  
          <p class="mt-1 text-sm text-gray-600">
            
          
          
          </p>
      </header>

     
      <form method="post" action="{{route("admin.Hashiis.update", $hashiis->id)}}" class="mt-6 space-y-6 p-6 bg-white shadow-lg rounded-lg" enctype="multipart/form-data">
      @method("PATCH")
      @csrf

    <h1 class="text-2xl font-semibold text-blue-600 border-b pb-2">Qeybta Darafka Koowaad</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
            <x-input-label for="Tix" :value="__('Tix')" />
            <x-text-input id="Tix" name="Tix" type="text" class="w-full" value="{{$hashiis->Tix }}" />
            <x-input-error :messages="$errors->get('Tix')" />
        </div>
        <div>
            <x-input-label for="darafkaKoowaad" :value="__('Darafka Koowaad')" />
            <x-text-input id="darafkaKoowaad" name="darafkaKoowaad" type="text" class="w-full" value="{{ $hashiis->darafkaKoowaad }}" />
            <x-input-error :messages="$errors->get('darafkaKoowaad')" />
        </div>

        <div>
            <x-input-label for="MatalahaDarafkaKowaad" :value="__('Matalaha Darafka Kowaad')" />
            <x-text-input id="MatalahaDarafkaKowaad" name="MatalahaDarafkaKowaad" type="text" class="w-full" value="{{ $hashiis->MatalahaDarafkaKowaad }}" />
            <x-input-error :messages="$errors->get('MatalahaDarafkaKowaad')" />
        </div>

        <div>
            <x-input-label for="TitlekaMatalahaDarafkaKowaad" :value="__('Titleka Matalaha Daraf kaKowaad')" />
            <x-text-input id="TitlekaMatalahaDarafkaKowaad" name="TitlekaMatalahaDarafkaKowaad" type="text" class="w-full" value="{{ $hashiis->TitlekaMatalahaDarafkaKowaad }}" />
            <x-input-error :messages="$errors->get('TitlekaMatalahaDarafkaKowaad')" />
        </div>
        <div>
            <x-input-label for="sawirkaTitlekaMatalahaDarafkoowaad" :value="__('image(Optional)')" />
            <x-text-input id="sawirkaTitlekaMatalahaDarafkoowaad" name="sawirkaTitlekaMatalahaDarafkoowaad" type="file" class="w-full" value="{{ $hashiis->sawirkaTitlekaMatalahaDarafkoowaad }}"  />
            <x-input-error :messages="$errors->get('sawirkaTitlekaMatalahaDarafkoowaad')" />
        </div>
    </div>

    <h1 class="text-2xl font-semibold text-blue-600 border-b pb-2">Qebta Darafka Labaad</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label for="darafkalabaad" :value="__('darafka labaad')" />
            <x-text-input id="darafkalabaad" name="darafkalabaad" type="text" class="w-full" value="{{ $hashiis->darafkalabaad }}" />
            <x-input-error :messages="$errors->get('darafkalabaad')" />
        </div>

        <div>
            <x-input-label for="MatalahaDarafkalabaad" :value="__('Matalaha Darafka labaad')" />
            <x-text-input id="MatalahaDarafkalabaad" name="MatalahaDarafkalabaad" type="text" class="w-full" value="{{ $hashiis->MatalahaDarafkalabaad }}" />
            <x-input-error :messages="$errors->get('MatalahaDarafkalabaad')" />
        </div>

        <div>
            <x-input-label for="TitlekaMatalahaDarafkalabaad" :value="__('Titleka Matalaha Darafka labaad')" />
            <x-text-input id="TitlekaMatalahaDarafkalabaad" name="TitlekaMatalahaDarafkalabaad" type="text" class="w-full" value="{{ $hashiis->TitlekaMatalahaDarafkalabaad }}" />
            <x-input-error :messages="$errors->get('TitlekaMatalahaDarafkalabaad')" />
        </div>

        <div>
            <x-input-label for="sawirkaTitlekaMatalahaDarafkalabaad" :value="__('image(Optional)')" />
            <x-text-input id="sawirkaTitlekaMatalahaDarafkalabaad" name="sawirkaTitlekaMatalahaDarafkalabaad" type="file" class="w-full" value="{{ $hashiis->sawirkaTitlekaMatalahaDarafkalabaad }}"  />
            <x-input-error :messages="$errors->get('sawirkaTitlekaMatalahaDarafkalabaad')" />
        </div>
    </div>

  

    <h1 class="text-2xl font-semibold text-blue-600 border-b pb-2">Qodobada Hashiis</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label for="NoocaHashiiska" :value="__('NoocaHashiiska')" />
            <x-text-input id="NoocaHashiiska" name="NoocaHashiiska" type="text" class="w-full" value="{{ $hashiis->NoocaHashiiska }}" />
            <x-input-error :messages="$errors->get('NoocaHashiiska')" />
        </div>
        



   

    <div class="mb-4">
        <x-input-label for="numberkaQodobadaHashiiska" :value="__('Numberka Qodobada Hashiiska')" />
        <select name="numberkaQodobadaHashiiska" id="numberkaQodobadaHashiiska" class="w-full border rounded-lg p-2" onchange="showFields()">
            <option value="" selected>Choose Type</option>
            @for ($i = 1; $i <= 20; $i++)
                <option value="{{ $i }}" {{ $hashiis->numberkaQodobadaHashiiska == $i ? 'selected' : '' }}>
                    {{ $i }}
                </option>
            @endfor
        </select>
        <x-input-error :messages="$errors->get('numberkaQodobadaHashiiska')" />
    </div>

    @for ($i = 1; $i <= 20; $i++)
        @php
            $fieldName = $i <= 10 ? "Qodobka" . ["Kowaad", "Labaad", "Saddexaad", "Afaraad", "Shanaad", "Lixaad", "Todobaad", "Siddeedaad", "Sagaalaad", "Tobnaad"][$i-1] : 
                         "Qodobka" . ["Kow Iyo Tobnaad", "Labo Iyo Tobnaad", "Saddex Iyo Tobnaad", "Afar Iyo Tobnaad", "Shan Iyo Tobnaad", "Lix Iyo Tobnaad", "Todob Iyo Tobnaad", "Siddeede Iyo Tobnaad", "Sagaali Iyo Tobnaad", "Labaatanaad"][$i-11];
        @endphp
        <div id="qodob-{{ $i }}" class="qodob hidden">
            <x-input-label for="{{ $fieldName }}" :value="__(ucwords(str_replace('Qodobka', 'Qodobka ', $fieldName)))" />
            <x-text-input id="{{ $fieldName }}" name="{{ $fieldName }}" type="text" class="w-full" 
                          value="{{ $hashiis->{$fieldName} }}" />
            <x-input-error :messages="$errors->get($fieldName)" />
        </div>
    @endfor


   

   


    



    </div>
    <h1 class="text-2xl font-semibold mt-12 mb-6 text-blue-600 ">Qeybta Markhaatiyaasha</h1>

<!-- one Witness Section -->


<!-- Witness Sections Placeholder -->
<div id="witnessContainer">
 
<div class="mb-12">

<x-input-error class="mt-2" :messages="$errors->get('NumberkaMarkhaatiyaasha')" />
<h2 class="text-xl font-medium mb-4 text-blue-500">Markhaatiga Koowaad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="FirstWitnessName" :value="__(' Name')" />
        <x-text-input id="FirstWitnessName" name="oneWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->oneWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessName')" />
    </div>
    <div>
        <x-input-label for="oneWitnessPhone" :value="__('Phone')" />
        <x-text-input id="oneWitnessPhone" name="oneWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->oneWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="FirtsWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="oneWitnessImage" name="oneWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->oneWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessImage')" />
    </div>
    <div>
        <x-input-label for="oneWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="oneWitnessAddress" name="oneWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->oneWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="oneWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="oneWitnessDocument" name="oneWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->oneWitnessDocument }}" />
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
        <x-text-input id="twoWitnessName" name="twoWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->twoWitnessName}}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessName')" />
    </div>
    <div>
        <x-input-label for="twoWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="twoWitnessPhone" name="twoWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->twoWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="twoWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="twoWitnessImage" name="twoWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->twoWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessImage')" />
    </div>
    <div>
        <x-input-label for="twoWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="twoWitnessAddress" name="twoWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->twoWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="twoWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="twoWitnessDocument" name="twoWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->twoWitnessDocument }}" />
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
        <x-text-input id="threeWitnessName" name="threeWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->threeWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessName')" />
    </div>
    <div>
        <x-input-label for="threeWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="threeWitnessPhone" name="threeWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->threeWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="threeWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="threeWitnessImage" name="threeWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->threeWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessImage')" />
    </div>
    <div>
        <x-input-label for="threeWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="threeWitnessAddress" name="threeWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->threeWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="threeWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="threeWitnessDocument" name="threeWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->threeWitnessDocument }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessDocument')" />
    </div>
</div>
</div>

<div>
<h2 class="text-xl font-medium mb-4 text-blue-500">Markhaatiga Afaraad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="fourWitnessName" :value="__('Name(Optional)')" />
        <x-text-input id="fourWitnessName" name="fourWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->fourWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessName')" />
    </div>
    <div>
        <x-input-label for="fourWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="fourWitnessPhone" name="fourWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->fourWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="fourWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="fourWitnessImage" name="fourWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->fourWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessImage')" />
    </div>
    <div>
        <x-input-label for="fourWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="fourWitnessAddress" name="fourWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->fourWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="fourWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="fourWitnessDocument" name="fourWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->fourWitnessDocument }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessDocument')" />
    </div>
</div>
</div>

<div>
<h2 class="text-xl font-medium mb-4 text-blue-500">Markhaatiga Shanaad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="fiveWitnessName" :value="__('Name(Optional)')" />
        <x-text-input id="fiveWitnessName" name="fiveWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->fiveWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessName')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="fiveWitnessPhone" name="fiveWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->fiveWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="fiveWitnessImage" name="fiveWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->fiveWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessImage')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="fiveWitnessAddress" name="fiveWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->fiveWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="fiveWitnessDocument" name="fiveWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $hashiis->fiveWitnessDocument }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessDocument')" />
    </div>
</div>
</div>
</div>


    <h1 class="text-2xl font-semibold mb-4 text-blue-600">Xogta Nootaayada</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label for="QiimahaNootaayada" :value="__('Qiimaha Nootaayada')" />
            <x-text-input id="QiimahaNootaayada" name="QiimahaNootaayada" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-sm focus:ring-blue-400" value="{{ $hashiis->QiimahaNootaayada }}" />
            <x-input-error :messages="$errors->get('QiimahaNootaayada')" />
        </div>

        <div>
            <x-input-label for="DateNotaayoHashiis" :value="__('Taariikhda Nootaayada')" />
            <x-text-input id="DateNotaayoHashiis" name="DateNotaayoHashiis" type="date" class="mt-1 block w-full p-3 border rounded-lg shadow-sm focus:ring-blue-400" value="{{ $hashiis->DateNotaayoHashiis }}" />
            <x-input-error :messages="$errors->get('DateNotaayoHashiis')" />
        </div>
    </div>

    <div class="mt-6 text-center">
        <x-primary-button class="mt-5 w-full text-center">{{ __('Update') }}</x-primary-button>
    </div>





    </form>



      <script>
        function showFields() {
    // Get the selected number
    var numberOfFields = document.getElementById('numberkaQodobadaHashiiska').value;

    // Hide all qodob divs
    for (var i = 1; i <= 20; i++) {
        var qodobDiv = document.getElementById('qodob-' + i);
        if (i <= numberOfFields) {
            qodobDiv.style.display = 'block'; // Show the div if it's within the selected range
        } else {
            qodobDiv.style.display = 'none'; // Hide the div if it's outside the selected range
        }
    }
}

// Initially call the function to set the right visibility based on the selected number
window.onload = function() {
    showFields(); // Ensure fields are correctly shown when the page loads
};

      </script>
    </x-section>
</x-app-layout>