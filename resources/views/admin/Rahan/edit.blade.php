<x-app-layout>
<x-section>
  

  <header>
          <h2 class="text-lg font-medium text-gray-900">
              edit New Rahan
             
          </h2>
  
          <p class="mt-1 text-sm text-gray-600">
            
          
          
          </p>
      </header>

     
      <form method="post" action="{{route("admin.Rahan.update", $rahan->id)}}" class="mt-6 space-y-6 p-6 bg-white shadow-lg rounded-lg" enctype="multipart/form-data">
      @method("PATCH")
      @csrf

    <h1 class="text-2xl font-semibold text-blue-600 border-b pb-2">Qeybta Darafa Koowaad</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
            <x-input-label for="Tix" :value="__('Tix')" />
            <x-text-input id="Tix" name="Tix" type="text" class="w-full" value="{{ $rahan->Tix }}" />
            <x-input-error :messages="$errors->get('Tix')" />
        </div>
        <div>
            <x-input-label for="darafkaKoowaad" :value="__('Darafka Koowaad')" />
            <x-text-input id="darafkaKoowaad" name="darafkaKoowaad" type="text" class="w-full" value="{{ $rahan->darafkaKoowaad }}" />
            <x-input-error :messages="$errors->get('darafkaKoowaad')" />
        </div>

        <div>
            <x-input-label for="MatalahaDarafkaKowaad" :value="__('Matalaha Darafka Kowaad')" />
            <x-text-input id="MatalahaDarafkaKowaad" name="MatalahaDarafkaKowaad" type="text" class="w-full" value="{{ $rahan->MatalahaDarafkaKowaad }}" />
            <x-input-error :messages="$errors->get('MatalahaDarafkaKowaad')" />
        </div>

        <div>
            <x-input-label for="TitlekaMatalahaDarafkaKowaad" :value="__('Titleka Matalaha Daraf kaKowaad')" />
            <x-text-input id="TitlekaMatalahaDarafkaKowaad" name="TitlekaMatalahaDarafkaKowaad" type="text" class="w-full" value="{{ $rahan->TitlekaMatalahaDarafkaKowaad }}" />
            <x-input-error :messages="$errors->get('TitlekaMatalahaDarafkaKowaad')" />
        </div>

        <div>
            <x-input-label for="sawirkaTitlekaMatalahaDarafkoowaad" :value="__('image(Optional)')" />
            <x-text-input id="sawirkaTitlekaMatalahaDarafkoowaad" name="sawirkaTitlekaMatalahaDarafkoowaad" type="file" class="w-full" value="{{ $rahan->sawirkaTitlekaMatalahaDarafkoowaad }}" />
            <x-input-error :messages="$errors->get('sawirkaTitlekaMatalahaDarafkoowaad')" />
        </div>
    </div>

    <h1 class="text-2xl font-semibold text-blue-600 border-b pb-2">Qebta Darafka Labaad</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      

        <div>
            <x-input-label for="MatalahaDarafkalabaad" :value="__('Matalaha Darafka labaad')" />
            <x-text-input id="MatalahaDarafkalabaad" name="MatalahaDarafkalabaad" type="text" class="w-full" value="{{ $rahan->MatalahaDarafkalabaad }}" />
            <x-input-error :messages="$errors->get('MatalahaDarafkalabaad')" />
        </div>

        <div>
            <x-input-label for="TitlekaMatalahaDarafkalabaad" :value="__('Titleka Matalaha Darafka labaad')" />
            <x-text-input id="TitlekaMatalahaDarafkalabaad" name="TitlekaMatalahaDarafkalabaad" type="text" class="w-full" value="{{ $rahan->TitlekaMatalahaDarafkalabaad }}" />
            <x-input-error :messages="$errors->get('TitlekaMatalahaDarafkalabaad')" />
        </div>

        <div>
            <x-input-label for="sawirkaTitlekaMatalahaDarafkalabaad" :value="__('image(Optional)')" />
            <x-text-input id="sawirkaTitlekaMatalahaDarafkalabaad" name="sawirkaTitlekaMatalahaDarafkalabaad" type="file" class="w-full" value="{{ $rahan->sawirkaTitlekaMatalahaDarafkalabaad }}"  />
            <x-input-error :messages="$errors->get('sawirkaTitlekaMatalahaDarafkalabaad')" />
        </div>
    </div>

  

    <h1 class="text-2xl font-semibold text-blue-600 border-b pb-2">Xogta Rahanta</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label for="QiimahaMaalgelinta" :value="__('QiimahaMaalgelinta')" />
            <x-text-input id="QiimahaMaalgelinta" name="QiimahaMaalgelinta" type="text" class="w-full" value="{{ $rahan->QiimahaMaalgelinta }}" />
            <x-input-error :messages="$errors->get('QiimahaMaalgelinta')" />
        </div>

        <div>
            <x-input-label for="address" :value="__('Magaalada')" />
            <x-text-input id="address" name="address" type="text" class="w-full" value="{{$rahan->address }}" />
            <x-input-error :messages="$errors->get('address')" />
        </div>

        <div>
            <x-input-label for="NoocaHantida" :value="__('Nooca Hantida')" />
            <x-text-input id="NoocaHantida" name="NoocaHantida" type="text" class="w-full" value="{{$rahan->NoocaHantida }}" />
            <x-input-error :messages="$errors->get('NoocaHantida')" />
        </div>


        <div>
            <x-input-label for="MeeshAyKuYaallaan" :value="__('Meesha Ay Ku yaallaan')" />
            <x-text-input id="MeeshAyKuYaallaan" name="MeeshAyKuYaallaan" type="text" class="w-full" value="{{$rahan->MeeshAyKuYaallaan }}" />
            <x-input-error :messages="$errors->get('MeeshAyKuYaallaan')" />
        </div>

        <div>
            <x-input-label for="Cabbirkeeda" :value="__('Cabbirka')" />
            <x-text-input id="Cabbirkeeda" name="Cabbirkeeda" type="text" class="w-full" value="{{$rahan->Cabbirkeeda }}" />
            <x-input-error :messages="$errors->get('Cabbirkeeda')" />
        </div>

        <div>
            <x-input-label for="GuriNumber" :value="__('GuriNumber/Dhul')" />
            <x-text-input id="GuriNumber" name="GuriNumber" type="text" class="w-full" value="{{$rahan->GuriNumber }}" />
            <x-input-error :messages="$errors->get('GuriNumber')" />
        </div>

        <div>
            <x-input-label for="Mulkiyadda" :value="__('Mulkiyadda/File Num')" />
            <x-text-input id="Mulkiyadda" name="Mulkiyadda" type="text" class="w-full" value="{{ $rahan->Mulkiyadda }}" />
            <x-input-error :messages="$errors->get('Mulkiyadda')" />
        </div>


        <div>
            <x-input-label for="QiimahaDhismaha" :value="__('QiimahaDhismaha')" />
            <x-text-input id="QiimahaDhismaha" name="QiimahaDhismaha" type="text" class="w-full" value="{{ $rahan->QiimahaDhismaha }}" />
            <x-input-error :messages="$errors->get('QiimahaDhismaha')" />
        </div>
    





    </div>

   

    <h1 class="text-2xl font-semibold mb-4 text-blue-600">Xogta Nootaayada</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label for="QiimahaNootaayada" :value="__('Qiimaha Nootaayada')" />
            <x-text-input id="QiimahaNootaayada" name="QiimahaNootaayada" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-sm focus:ring-blue-400" value="{{ $rahan->QiimahaNootaayada }}" />
            <x-input-error :messages="$errors->get('QiimahaNootaayada')" />
        </div>

        <div>
            <x-input-label for="DateNotaayoRahan" :value="__('Taariikhda Nootaayada')" />
            <x-text-input id="DateNotaayoRahan" name="DateNotaayoRahan" type="date" class="mt-1 block w-full p-3 border rounded-lg shadow-sm focus:ring-blue-400" value="{{ $rahan->DateNotaayoRahan }}" />
            <x-input-error :messages="$errors->get('DateNotaayoRahan')" />
        </div>
    </div>

    <div class="mt-6 text-center">
        <x-primary-button class="mt-5 w-full text-center">{{ __('Update') }}</x-primary-button>
    </div>





    </form>

 



      
    </x-section>
</x-app-layout>