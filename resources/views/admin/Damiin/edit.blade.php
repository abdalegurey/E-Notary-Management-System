<x-app-layout>
    <x-section>
    <header>
          <h2 class="text-lg font-medium text-gray-900">
              Add New Damaanad
             
          </h2>
  
          <p class="mt-1 text-sm text-gray-600">
            
          
          
          </p>
      </header>

      <form method="post" action="{{ route("admin.Damiinka.update", $damiin->id) }}" class="mt-6 space-y-6" enctype="multipart/form-data">
    @csrf
    @method("PATCH")

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Damiin Section -->
        <div class="bg-white p-6 rounded-lg shadow-lg border">
            <h2 class="text-2xl font-semibold text-blue-600 mb-4">Qeybta Damiinka</h2>

            <div class="space-y-4">
            <div class="mb-4">
                <x-input-label for="Tix" :value="__('Tix')" />
                <x-text-input id="Tix" name="Tix" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $damiin->Tix }}" />
                <x-input-error class="mt-2" :messages="$errors->get('Tix')" />
            </div>
                <div>
                    <x-input-label for="DamiinName" :value="__('Magaca Damiinka')" />
                    <x-text-input id="DamiinName" name="DamiinName" type="text" 
                        class="input-field" value="{{$damiin->DamiinName }}" />
                    <x-input-error class="mt-2" :messages="$errors->get('DamiinName')" />
                </div>

                <div>
                    <x-input-label for="DamiinPhone" :value="__('Numberka Damiinka')" />
                    <x-text-input id="DamiinPhone" name="DamiinPhone" type="text" 
                        class="input-field" value="{{ $damiin->DamiinPhone }}" />
                    <x-input-error class="mt-2" :messages="$errors->get('DamiinPhone')" />
                </div>

                <div>
                <x-input-label for="NoocaAqoonsiga" :value="__('Nooca Aqoonsiga')" />
                <select name="NoocaAqoonsiga" class="input-field">
                    <option value="" selected>Choose Nooca Maalgelinta</option>
                    <option value="IDlambar" {{$damiin->NoocaAqoonsiga==='IDlambar' ? 'selected' : ""}}>IDlambar</option>
                    <option value="Passportlambar"{{$damiin->NoocaAqoonsiga==='Passportlambar' ? 'selected' : ""}}>Passportlambar</option>
                    
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('NoocaAqoonsiga')" />
            </div>

                <div>
                    <x-input-label for="Aqoonsi" :value="__('Id aqoonsi')" />
                    <x-text-input id="Aqoonsi" name="Aqoonsi" type="text" 
                        class="input-field" value="{{ $damiin->Aqoonsi }}" />
                    <x-input-error class="mt-2" :messages="$errors->get('Aqoonsi')" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="Address" :value="__('Country(Optional)')" />
                        <x-text-input id="Address" name="Address" type="text" 
                            class="input-field" value="{{$damiin->Address }}" />
                        <x-input-error class="mt-2" :messages="$errors->get('Address')" />
                    </div>

                    <div>
                        <x-input-label for="City" :value="__('City')" />
                        <x-text-input id="City" name="City" type="text" 
                            class="input-field" value="{{ $damiin->City }}" />
                        <x-input-error class="mt-2" :messages="$errors->get('City')" />
                    </div>

                    <div>
                        <x-input-label for="xaafadda" :value="__('xaafadda(Optional)')" />
                        <x-text-input id="xaafadda" name="xaafadda" type="text" 
                            class="input-field" value="{{ $damiin->xaafadda }}" />
                        <x-input-error class="mt-2" :messages="$errors->get('xaafadda')" />
                    </div>
                </div>

                <div>
                    <x-input-label for="image" :value="__('Upload Image(Optional)')" />
                    <x-text-input id="image" name="image" type="file" 
                        class="input-field"  value="{{ $damiin->image }}"  />
                    <x-input-error class="mt-2" :messages="$errors->get('image')" />
                </div>
            </div>
        </div>

        <!-- Macmiil Section -->
        <div class="bg-white p-6 rounded-lg shadow-lg border">
            <h2 class="text-2xl font-semibold text-blue-600 mb-4">Qeybta Macmiilka</h2>

            <div class="space-y-4">
                <div>
                    <x-input-label for="MacmiilName" :value="__('Macmiil Name')" />
                    <x-text-input id="MacmiilName" name="MacmiilName" type="text" 
                        class="input-field" value="{{ $damiin->MacmiilName }}" />
                    <x-input-error class="mt-2" :messages="$errors->get('MacmiilName')" />
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Information -->
    <div class="bg-white p-6 rounded-lg shadow-lg border mt-6">
        <h2 class="text-2xl font-semibold text-blue-600 mb-4">Xogta Maalgelineed</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <x-input-label for="BankName" :value="__('Bank Name')" />
                <x-text-input id="BankName" name="BankName" type="text" 
                    class="input-field" value="{{ $damiin->BankName }}" />
                <x-input-error class="mt-2" :messages="$errors->get('BankName')" />
            </div>

 <div>
    <x-input-label for="NoocaMaalgelinta" :value="__('Nooca Maalgelinta')" />
    <select name="NoocaMaalgelinta" id="NoocaMaalgelinta" class="input-field" onchange="toggleMuraabaxoInput()">
        <option value="" selected>Choose Nooca Maalgelinta</option>
        <option value="Muraabaxo" {{ $damiin->NoocaMaalgelinta === 'Muraabaxo' ? 'selected' : '' }}>Muraabaxo</option>
        <option value="QardulXasan" {{ $damiin->NoocaMaalgelinta === 'QardulXasan' ? 'selected' : '' }}>QardulXasan</option>
        <option value="Al-ikhlaas" {{ $damiin->NoocaMaalgelinta === 'Al-ikhlaas' ? 'selected' : '' }}>Al-ikhlaas</option>
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('NoocaMaalgelinta')" />
</div>

<!-- Div-kaan waxaa la qarinayaa haddii aan la dooran Muraabaxo -->
<div id="shaygaMuraabaxadaDiv" style="display: none;">
    <x-input-label for="shaygaMuraabaxada" :value="__('Shayga Muraabaxada(Optional)')" />
    <x-text-input id="shaygaMuraabaxada" name="shaygaMuraabaxada" type="text" 
        class="input-field" value="{{ $damiin->shaygaMuraabaxada }}" />
    <x-input-error class="mt-2" :messages="$errors->get('shaygaMuraabaxada')" />
</div>




            <div>
                <x-input-label for="price" :value="__('price')" />
                <x-text-input id="price" name="price" type="text" 
                    class="input-field" value="{{ $damiin->price }}" />
                <x-input-error class="mt-2" :messages="$errors->get('price')" />
            </div>
            <div>
                <x-input-label for="LacagtiiAfsomali" :value="__('LacagtiiAfsomali')" />
                <x-text-input id="LacagtiiAfsomali" name="LacagtiiAfsomali" type="text" 
                    class="input-field" value="{{ $damiin->LacagtiiAfsomali }}" />
                <x-input-error class="mt-2" :messages="$errors->get('LacagtiiAfsomali')" />
            </div>

            

            <div>
                <x-input-label for="HaftadaBishii" :value="__('HaftadaBishii')" />
                <x-text-input id="HaftadaBishii" name="HaftadaBishii" type="text" 
                    class="input-field" value="{{ $damiin->HaftadaBishii }}" />
                <x-input-error class="mt-2" :messages="$errors->get('HaftadaBishii')" />
            </div>

            <div>
                <x-input-label for="MuddadaMaalgelintaLaguBixinayo" :value="__('MuddadaMaalgelintaLaguBixinayo')" />
                <x-text-input id="MuddadaMaalgelintaLaguBixinayo" name="MuddadaMaalgelintaLaguBixinayo" type="text" 
                    class="input-field" value="{{ $damiin->MuddadaMaalgelintaLaguBixinayo }}" />
                <x-input-error class="mt-2" :messages="$errors->get('MuddadaMaalgelintaLaguBixinayo')" />
            </div>

        </div>
    </div>

    <!-- Notaayo Section -->
    <div class="bg-white p-6 rounded-lg shadow-lg border mt-6">
        <h2 class="text-2xl font-semibold text-blue-600 mb-4">Xogta Nootaayada</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <x-input-label for="QiimahaNootaayada" :value="__('Qiimaha Nootaayada')" />
                <x-text-input id="QiimahaNootaayada" name="QiimahaNootaayada" type="text" 
                    class="input-field" value="{{$damiin->QiimahaNootaayada }}" />
                <x-input-error class="mt-2" :messages="$errors->get('QiimahaNootaayada')" />
            </div>

            <div>
                <x-input-label for="DateNotaayoDamiinka" :value="__('Date Notaayo Wakaalad')" />
                <x-text-input id="DateNotaayoDamiinka" name="DateNotaayoDamiinka" type="date" 
                    class="input-field" value="{{ $damiin->DateNotaayoDamiinka }}" />
                <x-input-error class="mt-2" :messages="$errors->get('DateNotaayoDamiinka')" />
            </div>
        </div>
    </div>

    <!-- Submit Button -->
    <div class="mt-6 text-center">
        <x-primary-button class="w-full text-center">{{ __('Update') }}</x-primary-button>
    </div>
</form>


<script>
    function toggleMuraabaxoInput() {
        let select = document.getElementById("NoocaMaalgelinta");
        let muraabaxoDiv = document.getElementById("shaygaMuraabaxadaDiv");

        if (select.value === "Muraabaxo") {
            muraabaxoDiv.style.display = "block";
        } else {
            muraabaxoDiv.style.display = "none";
        }
    }

    // Waxaa la hubinayaa haddii horey loo doortay Muraabaxo, si input-ka loo muujiyo
    document.addEventListener("DOMContentLoaded", function () {
        toggleMuraabaxoInput();
    });
</script>

    </x-section>
</x-app-layout>