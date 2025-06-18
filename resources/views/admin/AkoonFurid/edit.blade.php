<x-app-layout>
<x-section>
  

  <header>
          <h2 class="text-lg font-medium text-gray-900">
              Add New Codsi Akoon furid
             
          </h2>
  
          <p class="mt-1 text-sm text-gray-600">
            
          
          
          </p>
      </header>

     
      
      <form method="post" action="{{route("admin.CodsiAkoonFurid.update", $akoon->id)}}" class="mt-6 space-y-6 p-6 bg-white shadow-lg rounded-lg" enctype="multipart/form-data">
    @method("PATCH")
      @csrf

    <h1 class="text-2xl font-semibold text-blue-600 border-b pb-2">Qeybta Laga Buuxinayo Qofka cosanaya in loo furo akoon</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
            <x-input-label for="Tix" :value="__('Tix')" />
            <x-text-input id="Tix" name="Tix" type="text" class="w-full" value="{{ $akoon->Tix }}" />
            <x-input-error :messages="$errors->get('Tix')" />
        </div>
        <div>
            <x-input-label for="ShaqsigaLoofurayo" :value="__('shaqsigaloo furayo Magaciisa')" />
            <x-text-input id="ShaqsigaLoofurayo" name="ShaqsigaLoofurayo" type="text" class="w-full" value="{{  $akoon->ShaqsigaLoofurayo }}" />
            <x-input-error :messages="$errors->get('ShaqsigaLoofurayo')" />
        </div>

        <div>
            <x-input-label for="sawirkashaqsigaLoofurayo" :value="__('Image(Optional)')" />
            <x-text-input id="sawirkashaqsigaLoofurayo" name="sawirkashaqsigaLoofurayo" type="file" class="w-full" value="{{  $akoon->sawirkashaqsigaLoofurayo }}" />
            <x-input-error :messages="$errors->get('sawirkashaqsigaLoofurayo')" />
        </div>

        <div>
            <x-input-label for="BankName" :value="__('Bank Name')" />
            <x-text-input id="BankName" name="BankName" type="text" class="w-full" value="{{  $akoon->BankName }}" />
            <x-input-error :messages="$errors->get('BankName')" />
        </div>

        <div>
            <x-input-label for="Address" :value="__('Magaalada')" />
            <x-text-input id="Address" name="Address" type="text" class="w-full" value="{{  $akoon->Address }}" />
            <x-input-error :messages="$errors->get('Address')" />
        </div>


        <div>
            <x-input-label for="MagacaAkoonkaLaguqorayo" :value="__('Magaca Akoonka Laguq orayo')" />
            <x-text-input id="MagacaAkoonkaLaguqorayo" name="MagacaAkoonkaLaguqorayo" type="text" class="w-full" value="{{  $akoon->MagacaAkoonkaLaguqorayo }}" />
            <x-input-error :messages="$errors->get('MagacaAkoonkaLaguqorayo')" />
        </div>

        
    </div>


  


    <h1 class="text-2xl font-semibold mt-12 mb-6 text-blue-600 ">Qeybta dadka awoodda uyeelanaya inay lacag kala baxaan</h1>

<!-- one Witness Section -->


<!-- Witness Sections Placeholder -->
<div id="witnessContainer">
 
<div class="mb-12">

<x-input-error class="mt-2" :messages="$errors->get('NumberkaMarkhaatiyaasha')" />
<h2 class="text-xl font-medium mb-4 text-blue-500">shaqsiga  Koowaad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="oneRemoveName" :value="__(' Name')" />
        <x-text-input id="oneRemoveName" name="oneRemoveName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{  $akoon->oneRemoveName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneRemoveName')" />
    </div>
    <div>
        <x-input-label for="oneRemovePhone" :value="__(' Phone')" />
        <x-text-input id="oneRemovePhone" name="oneRemovePhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{  $akoon->oneRemovePhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneRemovePhone')" />
    </div>
    <div>
        <x-input-label for="FirtsWitnessImage" :value="__('Image (Optional)')" />
        <x-text-input id="oneRemoveImage" name="oneRemoveImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{  $akoon->oneRemoveImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneRemoveImage')" />
    </div>
    
</div>
</div>

<!-- Second Witness Section -->
<div class="mb-12">
<h2 class="text-xl font-medium mb-4 text-blue-500">Qofka Labaad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="twoRemoveName" :value="__(' Name')" />
        <x-text-input id="twoRemoveName" name="twoRemoveName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{  $akoon->twoRemoveName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoRemoveName')" />
    </div>
    <div>
        <x-input-label for="twoRemovePhone" :value="__(' Phone')" />
        <x-text-input id="twoRemovePhone" name="twoRemovePhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{  $akoon->twoRemovePhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoRemovePhone')" />
    </div>
    <div>
        <x-input-label for="twoRemoveImage" :value="__(' Image(Optional)')" />
        <x-text-input id="twoRemoveImage" name="twoRemoveImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{  $akoon->twoRemoveImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoRemoveImage')" />
    </div>
   
</div>
</div>

<!-- Third Witness Section -->
<div>
<h2 class="text-xl font-medium mb-4 text-blue-500">shaqsiga Saddexaad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="threeRemoveName" :value="__(' Name(Optional)')" />
        <x-text-input id="threeRemoveName" name="threeRemoveName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{  $akoon->threeRemoveName}}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeRemoveName')" />
    </div>
    <div>
        <x-input-label for="threeRemovePhone" :value="__(' Phone(Optional)')" />
        <x-text-input id="threeRemovePhone" name="threeRemovePhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{  $akoon->threeRemovePhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeRemovePhone')" />
    </div>
    <div>
        <x-input-label for="threeRemoveImage" :value="__(' Image(Optional)')" />
        <x-text-input id="threeRemoveImage" name="threeRemoveImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{  $akoon->threeRemoveImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeRemoveImage')" />
    </div>
    
</div>
</div>

<div>
<h2 class="text-xl font-medium mb-4 text-blue-500">shaqsiga Afaraad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="fourRemoveName" :value="__(' Name(Optional)')" />
        <x-text-input id="fourRemoveName" name="fourRemoveName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{  $akoon->fourRemoveName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourRemoveName')" />
    </div>
    <div>
        <x-input-label for="fourRemovePhone" :value="__(' Phone(Optional)')" />
        <x-text-input id="fourRemovePhone" name="fourRemovePhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{  $akoon->fourRemovePhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourRemovePhone')" />
    </div>
    <div>
        <x-input-label for="fourRemoveImage" :value="__(' Image(Optional)')" />
        <x-text-input id="fourRemoveImage" name="fourRemoveImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{  $akoon->fourRemoveImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourRemoveImage')" />
    </div>
  
</div>
</div>

<div>
<h2 class="text-xl font-medium mb-4 text-blue-500">shaqsiga  Shanaad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="fiveRemoveName" :value="__(' Name(Optional)')" />
        <x-text-input id="fiveRemoveName" name="fiveRemoveName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{  $akoon->fiveRemoveName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveRemoveName')" />
    </div>
    <div>
        <x-input-label for="fiveRemovePhone" :value="__(' Phone(Optional)')" />
        <x-text-input id="fiveRemovePhone" name="fiveRemovePhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{  $akoon->fiveRemovePhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveRemovePhone')" />
    </div>
    <div>
        <x-input-label for="fiveRemoveImage" :value="__(' Image(Optional)')" />
        <x-text-input id="fiveRemoveImage" name="fiveRemoveImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{  $akoon->fiveRemoveImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveRemoveImage')" />
    </div>
   
</div>
</div>
</div>


    <h1 class="text-2xl font-semibold mb-4 text-blue-600">Xogta Nootaayada</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label for="QiimahaNootaayada" :value="__('Qiimaha Nootaayada')" />
            <x-text-input id="QiimahaNootaayada" name="QiimahaNootaayada" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-sm focus:ring-blue-400" value="{{  $akoon->QiimahaNootaayada }}" />
            <x-input-error :messages="$errors->get('QiimahaNootaayada')" />
        </div>

        <div>
            <x-input-label for="DateNotaayoAkoonFurid" :value="__('Taariikhda Nootaayada')" />
            <x-text-input id="DateNotaayoAkoonFurid" name="DateNotaayoAkoonFurid" type="date" class="mt-1 block w-full p-3 border rounded-lg shadow-sm focus:ring-blue-400" value="{{    $akoon->DateNotaayoAkoonFurid }}" />
            <x-input-error :messages="$errors->get('DateNotaayoAkoonFurid')" />
        </div>
    </div>

    <div class="mt-6 text-center">
        <x-primary-button class="mt-5 w-full text-center">{{ __('Update') }}</x-primary-button>
    </div>





    </form>

  

      
    </x-section>
</x-app-layout>