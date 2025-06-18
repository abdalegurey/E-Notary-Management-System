

<x-app-layout>
<x-section>
  

  <header>
          <h2 class="text-lg font-medium text-gray-900">
              Edit New Suberloogo
             
          </h2>
  
          <p class="mt-1 text-sm text-gray-600">
            
          
          
          </p>
      </header>

     
      
      <form method="post" action="{{route("admin.Suberlogo.update", $suberlogo->id)}}" class="mt-6 space-y-6 p-6 bg-white shadow-lg rounded-lg" enctype="multipart/form-data">
    
      @method("PATCH")
      @csrf

    <h1 class="text-2xl font-semibold text-blue-600 border-b pb-2">Qeybta Qofka iska leh Guriga ama dhulka</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
            <x-input-label for="Tix" :value="__('Tix')" />
            <x-text-input id="Tix" name="Tix" type="text" class="w-full" value="{{ $suberlogo->Tix }}" />
            <x-input-error :messages="$errors->get('Tix')" />
        </div>
        <div>
            <x-input-label for="ownerName" :value="__('Name')" />
            <x-text-input id="ownerName" name="ownerName" type="text" class="w-full" value="{{ $suberlogo->ownerName }}" />
            <x-input-error :messages="$errors->get('ownerName')" />
        </div>

        <div>
            <x-input-label for="jinsiyad" :value="__('Jinsiyad')" />
            <x-text-input id="jinsiyad" name="jinsiyad" type="text" class="w-full" value="{{ $suberlogo->jinsiyad }}" />
            <x-input-error :messages="$errors->get('jinsiyad')" />
        </div>

        <div>
            <x-input-label for="magalaada" :value="__('Magaalada')" />
            <x-text-input id="magalaada" name="magalaada" type="text" class="w-full" value="{{ $suberlogo->magalaada }}" />
            <x-input-error :messages="$errors->get('magalaada')" />
        </div>

        <div>
            <x-input-label for="ownerMotherName" :value="__('Mother Name')" />
            <x-text-input id="ownerMotherName" name="ownerMotherName" type="text" class="w-full" value="{{ $suberlogo->ownerMotherName }}" />
            <x-input-error :messages="$errors->get('ownerMotherName')" />
        </div>

        <div>
            <x-input-label for="phone" :value="__('phone')" />
            <x-text-input id="phone" name="phone" type="text" class="w-full" value="{{ $suberlogo->phone }}" />
            <x-input-error :messages="$errors->get('phone')" />
        </div>


        <div>
            <x-input-label for="ownerimage" :value="__('image(Optional)')" />
            <x-text-input id="ownerimage" name="ownerimage" type="file" class="w-full" value="{{ $suberlogo->ownerimage }}" />
            <x-input-error :messages="$errors->get('ownerimage')" />
        </div>
    </div>

    <h1 class="text-2xl font-semibold text-blue-600 border-b pb-2">Qebta Xogta Dhulka ama Guriga</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label for="Bari" :value="__('Cabirka Bari')" />
            <x-text-input id="Bari" name="Bari" type="text" class="w-full" value="{{ $suberlogo->Bari }}" />
            <x-input-error :messages="$errors->get('Bari')" />
        </div>

        <div>
            <x-input-label for="Waqooyi" :value="__('Cabirka Waqooyi')" />
            <x-text-input id="Waqooyi" name="Waqooyi" type="text" class="w-full" value="{{ $suberlogo->Waqooyi }}" />
            <x-input-error :messages="$errors->get('Waqooyi')" />
        </div>

        <div>
            <x-input-label for="koonfur" :value="__('Cabirka Koonfur')" />
            <x-text-input id="koonfur" name="koonfur" type="text" class="w-full" value="{{ $suberlogo->koonfur }}" />
            <x-input-error :messages="$errors->get('koonfur')" />
        </div>

        <div>
            <x-input-label for="Galbeed" :value="__('Cabirka Galbeed')" />
            <x-text-input id="Galbeed" name="Galbeed" type="text" class="w-full" value="{{ $suberlogo->Galbeed }}"  />
            <x-input-error :messages="$errors->get('Galbeed')" />
        </div>


        <div>
            <x-input-label for="xaafadda" :value="__('xaafadda')" />
            <x-text-input id="xaafadda" name="xaafadda" type="text" class="w-full" value="{{ $suberlogo->xaafadda }}" />
            <x-input-error :messages="$errors->get('xaafadda')" />
        </div>

        <div>
            <x-input-label for="Zone" :value="__('Zone')" />
            <x-text-input id="Zone" name="Zone" type="text" class="w-full" value="{{ $suberlogo->Zone }}" />
            <x-input-error :messages="$errors->get('Zone')" />
        </div>

        <div>
    <x-input-label for="Type" :value="__('Type')" />
    <select id="typeSelect" name="Type" class="p-2 block rounded mt-2 w-full text-slate-500">
        <option value="" selected>Choose Type</option>
        <option value="Guri" {{$suberlogo->Type==='Guri' ? 'selected' : ""}}>Guri</option>
        <option value="Dhul" {{$suberlogo->Type==='Dhul' ? 'selected' : ""}}>Dhul</option>
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('Type')" />
</div>

<!-- Qeybta Guri -->
<div id="guriFields" style="{{ $suberlogo->Type === 'Guri' ? 'display: block;' : 'display: none;' }}">
    <div>
        <x-input-label for="qolalka" :value="__('qolalka(Optional)')" />
        <x-text-input id="qolalka" name="qolalka" type="text" class="w-full" value="{{ $suberlogo->qolalka }}" />
        <x-input-error :messages="$errors->get('qolalka')" />
    </div>

    <div>
        <x-input-label for="suuliyaasha" :value="__('suuliyaasha(Optional)')" />
        <x-text-input id="suuliyaasha" name="suuliyaasha" type="text" class="w-full" value="{{ $suberlogo->suuliyaasha }}" />
        <x-input-error :messages="$errors->get('suuliyaasha')" />
    </div>

    <div>
        <x-input-label for="jikooyinka" :value="__('jikooyinka(Optional)')" />
        <x-text-input id="jikooyinka" name="jikooyinka" type="text" class="w-full" value="{{ $suberlogo->jikooyinka }}" />
        <x-input-error :messages="$errors->get('jikooyinka')" />
    </div>

    <div>
        <x-input-label for="Deyr" :value="__('Deyr(Optional)')" />
        <select name="Deyr" class="p-2 block rounded mt-2 w-full text-slate-500">
            <option value="" selected>Choose Deyr</option>
            <option value="Yes" {{$suberlogo->Deyr==='Yes' ? 'selected' : ""}}>Yes</option>
            <option value="No" {{$suberlogo->Deyr==='No' ? 'selected' : ""}}>No</option>
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('Deyr')" />
    </div>
</div>





        <div>
            <x-input-label for="east" :value="__('Soodinta Barri')" />
            <x-text-input id="east" name="east" type="text" class="w-full" value="{{ $suberlogo->east }}" />
            <x-input-error :messages="$errors->get('east')" />
        </div>

        <div>
            <x-input-label for="north" :value="__('Soohdinta Waqooyi')" />
            <x-text-input id="north" name="north" type="text" class="w-full" value="{{ $suberlogo->north }}"  />
            <x-input-error :messages="$errors->get('north')" />
        </div>


        <div>
            <x-input-label for="west" :value="__('Soodinta Galbeed')" />
            <x-text-input id="west" name="west" type="text" class="w-full" value="{{ $suberlogo->west }}" />
            <x-input-error :messages="$errors->get('west')" />
        </div>

        <div>
            <x-input-label for="south" :value="__('Soohdinta Koonfur')" />
            <x-text-input id="south" name="south" type="text" class="w-full" value="{{ $suberlogo->south }}"  />
            <x-input-error :messages="$errors->get('south')" />
        </div>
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
        <x-input-label for="FirstWitnessName" :value="__('Name')" />
        <x-text-input id="FirstWitnessName" name="oneWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->oneWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessName')" />
    </div>
    <div>
        <x-input-label for="oneWitnessPhone" :value="__('Phone')" />
        <x-text-input id="oneWitnessPhone" name="oneWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->oneWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="FirtsWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="oneWitnessImage" name="oneWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->oneWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessImage')" />
    </div>
    <div>
        <x-input-label for="oneWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="oneWitnessAddress" name="oneWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->oneWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="oneWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="oneWitnessDocument" name="oneWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->oneWitnessDocument }}" />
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
        <x-text-input id="twoWitnessName" name="twoWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->twoWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessName')" />
    </div>
    <div>
        <x-input-label for="twoWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="twoWitnessPhone" name="twoWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->twoWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="twoWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="twoWitnessImage" name="twoWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->twoWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessImage')" />
    </div>
    <div>
        <x-input-label for="twoWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="twoWitnessAddress" name="twoWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->twoWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="twoWitnessDocument" :value="__('passport(Optional)')" />
        <x-text-input id="twoWitnessDocument" name="twoWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->twoWitnessDocument }}" />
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
        <x-text-input id="threeWitnessName" name="threeWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->threeWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessName')" />
    </div>
    <div>
        <x-input-label for="threeWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="threeWitnessPhone" name="threeWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->threeWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="threeWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="threeWitnessImage" name="threeWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->threeWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessImage')" />
    </div>
    <div>
        <x-input-label for="threeWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="threeWitnessAddress" name="threeWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->threeWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="threeWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="threeWitnessDocument" name="threeWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->threeWitnessDocument }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessDocument')" />
    </div>
</div>
</div>

<div>
<h2 class="text-xl font-medium mb-4 text-blue-500">Markhaatiga Afaraad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="fourWitnessName" :value="__('Name(Optional)')" />
        <x-text-input id="fourWitnessName" name="fourWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->fourWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessName')" />
    </div>
    <div>
        <x-input-label for="fourWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="fourWitnessPhone" name="fourWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->fourWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="fourWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="fourWitnessImage" name="fourWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->fourWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessImage')" />
    </div>
    <div>
        <x-input-label for="fourWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="fourWitnessAddress" name="fourWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->fourWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="fourWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="fourWitnessDocument" name="fourWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->fourWitnessDocument }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessDocument')" />
    </div>
</div>
</div>

<div>
<h2 class="text-xl font-medium mb-4 text-blue-500">Markhaatiga Shanaad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="fiveWitnessName" :value="__('Name(Optional)')" />
        <x-text-input id="fiveWitnessName" name="fiveWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->fiveWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessName')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="fiveWitnessPhone" name="fiveWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->fiveWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="fiveWitnessImage" name="fiveWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->fiveWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessImage')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="fiveWitnessAddress" name="fiveWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->fiveWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="fiveWitnessDocument" name="fiveWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $suberlogo->fiveWitnessDocument }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessDocument')" />
    </div>
</div>
</div>
</div>


    <h1 class="text-2xl font-semibold mb-4 text-blue-600">Xogta Nootaayada</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label for="QiimahaNootaayada" :value="__('Qiimaha Nootaayada')" />
            <x-text-input id="QiimahaNootaayada" name="QiimahaNootaayada" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-sm focus:ring-blue-400" value="{{ $suberlogo->QiimahaNootaayada }}" />
            <x-input-error :messages="$errors->get('QiimahaNootaayada')" />
        </div>

        <div>
            <x-input-label for="DateNotaayoSuberloogo" :value="__('Taariikhda Nootaayada')" />
            <x-text-input id="DateNotaayoSuberloogo" name="DateNotaayoSuberloogo" type="date" class="mt-1 block w-full p-3 border rounded-lg shadow-sm focus:ring-blue-400" value="{{ $suberlogo->DateNotaayoSuberloogo }}" />
            <x-input-error :messages="$errors->get('DateNotaayoSuberloogo')" />
        </div>
    </div>

    <div class="mt-6 text-center">
        <x-primary-button class="mt-5 w-full text-center">{{ __('Update') }}</x-primary-button>
    </div>





    </form>

   

<style>
    .hidden {
        display: none;
    }
</style>


<script>
    document.getElementById('typeSelect').addEventListener('change', function () {
        var guriFields = document.getElementById('guriFields');
        guriFields.style.display = (this.value === 'Guri') ? 'block' : 'none';
    });
</script>

      
    </x-section>
</x-app-layout>