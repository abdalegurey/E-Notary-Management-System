<x-app-layout>
<x-section>
  

  <header>
          <h2 class="text-lg font-medium text-gray-900">
              Add New Wakaalad
             
          </h2>
  
          <p class="mt-1 text-sm text-gray-600">
            
          
          
          </p>
      </header>

      <form method="post" action="{{ route('admin.Wakaalad.update', $wakaalad->id) }}" class="mt-6 space-y-6" enctype="multipart/form-data">
    @method('PATCH')
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Wakiishaha Section -->
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <h1 class="text-2xl font-semibold mb-4 text-blue-600">Qebta Wakiishaha</h1>
            <div class="mb-4">
                <x-input-label for="Tix" :value="__('Tix')" />
                <x-text-input id="Tix" name="Tix" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $wakaalad->ix }}" />
                <x-input-error class="mt-2" :messages="$errors->get('Tix')" />
            </div>

            <div class="mb-4">
                <x-input-label for="MagacaWakiishaha" :value="__('Magaca Wakiishaha')" />
                <x-text-input 
                    id="MagacaWakiishaha" 
                    name="MagacaWakiishaha" 
                    type="text" 
                    class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" 
                    value="{{ $wakaalad->MagacaWakiishaha }}" 
                />
                <x-input-error class="mt-2" :messages="$errors->get('MagacaWakiishaha')" />
            </div>

            <div class="mb-4">
                <x-input-label for="NumberkaWakiishaha" :value="__('Numberka Wakiishaha')" />
                <x-text-input 
                    id="NumberkaWakiishaha" 
                    name="NumberkaWakiishaha" 
                    type="text" 
                    class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" 
                    value="{{ $wakaalad->NumberkaWakiishaha }}" 
                />
                <x-input-error class="mt-2" :messages="$errors->get('NumberkaWakiishaha')" />
            </div>

            <div class="mb-4">
                <x-input-label for="sawirkaWakiishaha" :value="__('Sawirka Wakiishaha(Optional)')" />
                <x-text-input 
                    id="sawirkaWakiishaha" 
                    name="sawirkaWakiishaha" 
                    type="file" 
                    class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" 
                />
                <x-input-error class="mt-2" :messages="$errors->get('sawirkaWakiishaha')" />
            </div>
        </div>

        <!-- Wakiilka Section -->
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <h1 class="text-2xl font-semibold mb-4 text-blue-600">Qebta Wakiilka</h1>

            <div class="mb-4">
                <x-input-label for="MagacaWakiilka" :value="__('Magaca Wakiilka')" />
                <x-text-input 
                    id="MagacaWakiilka" 
                    name="MagacaWakiilka" 
                    type="text" 
                    class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" 
                    value="{{ $wakaalad->MagacaWakiilka }}" 
                />
                <x-input-error class="mt-2" :messages="$errors->get('MagacaWakiilka')" />
            </div>

            <div class="mb-4">
                <x-input-label for="NumberkaWakiilka" :value="__('Numberka Wakiilka')" />
                <x-text-input 
                    id="NumberkaWakiilka" 
                    name="NumberkaWakiilka" 
                    type="text" 
                    class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" 
                    value="{{ $wakaalad->NumberkaWakiilka }}" 
                />
                <x-input-error class="mt-2" :messages="$errors->get('NumberkaWakiilka')" />
            </div>

            <div class="mb-4">
                <x-input-label for="sawirkaWakiilka" :value="__('Sawirka Wakiilka(Optional)')" />
                <x-text-input 
                    id="sawirkaWakiilka" 
                    name="sawirkaWakiilka" 
                    type="file" 
                    class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" 
                />
                <x-input-error class="mt-2" :messages="$errors->get('sawirkaWakiilka')" />
            </div>

            <div class="mb-4">
            <x-input-label for="Type" :value="__('Type')" />
            <select name="Type" class="p-2 block rounded mt-2 w-full text-slate-500">
        <option value="" selected>Choose Type</option>
        <option value="Gabar" {{$wakaalad->Type==='Gabar' ? 'selected' : ""}} >Gabar</option>
        <option value="Wiil" {{$wakaalad->Type==='Wiil' ? 'selected' : ""}}>Wiil</option>
        <option value="Odey" {{$wakaalad->Type==='Odey' ? 'selected' : ""}}>Odey</option>
        <option value="Maamo" {{$wakaalad->Type==='Maamo' ? 'selected' : ""}}>Maamo</option>
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('Type')" />
        </div>

        <!-- Xogta Wakaalada Section -->
        <div class="bg-white p-6 rounded-lg shadow-lg col-span-full">
            <h1 class="text-2xl font-semibold mb-4 text-blue-600">Qebta Xogta Wakaalada</h1>

            <div class="mb-4">
                <x-input-label for="BankName" :value="__('Bank Name')" />
                <x-text-input 
                    id="BankName" 
                    name="BankName" 
                    type="text" 
                    class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" 
                    value="{{ $wakaalad->BankName }}" 
                />
                <x-input-error class="mt-2" :messages="$errors->get('BankName')" />
            </div>

            <div class="mb-4">
                <x-input-label for="price" :value="__('Price')" />
                <x-text-input 
                    id="price" 
                    name="price" 
                    type="text" 
                    class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" 
                    value="{{ $wakaalad->price }}" 
                />
                <x-input-error class="mt-2" :messages="$errors->get('price')" />
            </div>

            <div class="mb-4">
                <x-input-label for="LacagtiiAfsomali" :value="__('LacagtiiAfsomali')" />
                <x-text-input 
                    id="LacagtiiAfsomali" 
                    name="LacagtiiAfsomali" 
                    type="text" 
                    class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" 
                    value="{{ $wakaalad->LacagtiiAfsomali }}" 
                />
                <x-input-error class="mt-2" :messages="$errors->get('LacagtiiAfsomali')" />
            </div>

            <div class="mb-4">
                <x-input-label for="QiimahaNootaayada" :value="__('Qiimaha Nootaayada')" />
                <x-text-input 
                    id="QiimahaNootaayada" 
                    name="QiimahaNootaayada" 
                    type="text" 
                    class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" 
                    value="{{ $wakaalad->QiimahaNootaayada }}" 
                />
                <x-input-error class="mt-2" :messages="$errors->get('QiimahaNootaayada')" />
            </div>

            <div class="mb-4">
                <x-input-label for="DateNotaayoWakaalad" :value="__('Date Nootaayo Wakaalad')" />
                <x-text-input 
                    id="DateNotaayoWakaalad" 
                    name="DateNotaayoWakaalad" 
                    type="date" 
                    class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" 
                    value="{{ $wakaalad->DateNotaayoWakaalad }}" 
                />
                <x-input-error class="mt-2" :messages="$errors->get('DateNotaayoWakaalad')" />
            </div>
        </div>
    </div>

    <div class="mt-6 text-center">
        <x-primary-button class="mt-5 w-full">{{ __('Update') }}</x-primary-button>
    </div>
</form>




    
      </x-section>
</x-app-layout>