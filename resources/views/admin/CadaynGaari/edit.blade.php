

<x-app-layout>
<x-section>
  

  <header>
          <h2 class="text-lg font-medium text-gray-900">
              edit New Cadayn Gaari 
          </h2>
  
          <p class="mt-1 text-sm text-gray-600">
            
          
          
          </p>
      </header>

     
      <form method="post" action="{{route("admin.CadaynGaari.update",$cadayn->id)}}" class="mt-6 space-y-6 p-6 bg-white shadow-lg rounded-lg" enctype="multipart/form-data">
    
      @method("PATCH")
      @csrf
    <div class="mb-4">
                <x-input-label for="Tix" :value="__('Tix')" />
                <x-text-input id="Tix" name="Tix" type="text" class="mt-1 block w-full p-4 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->Tix }}" />
                <x-input-error class="mt-2" :messages="$errors->get('Tix')" />
            </div>

            <div>
        <x-input-label for="NumberkaMarkhaatiyaasha" :value="__('NumberkaMulkiilayaasha')" />
    <select name="NumberkaMulkiilayaasha" class="p-2 block rounded mt-2 w-full text-slate-500">
        <option value="" selected>Choose NumberkaMulkiilayaasha</option>
        <option value="1" {{$cadayn->NumberkaMulkiilayaasha==='1' ? 'selected' : ""}}>1</option>
        <option value="2"{{$cadayn->NumberkaMulkiilayaasha==='2' ? 'selected' : ""}}>2</option>
        <option value="3"{{$cadayn->NumberkaMulkiilayaasha==='3' ? 'selected' : ""}}>3</option>
        <option value="4"{{$cadayn->NumberkaMulkiilayaasha==='4' ? 'selected' : ""}}>4</option>
        <option value="5"{{$cadayn->NumberkaMulkiilayaasha==='5' ? 'selected' : ""}}>5</option>
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('NumberkaMulkiilayaasha')" />
</div>


<div>
        <x-input-label for="NumberkaMarkhaatiyaasha" :value="__('Numberka Markhaatiyaasha')" />
    <select name="NumberkaMarkhaatiyaasha" class="p-2 block rounded mt-2 w-full text-slate-500">
        <option value="" selected>Choose NumberkaMarkhaatiyaasha</option>
        <option value="1" {{$cadayn->NumberkaMarkhaatiyaasha==='1' ? 'selected' : ""}}>1</option>
        <option value="2"{{$cadayn->NumberkaMarkhaatiyaasha==='2' ? 'selected' : ""}}>2</option>
        <option value="3"{{$cadayn->NumberkaMarkhaatiyaasha==='3' ? 'selected' : ""}}>3</option>
        <option value="4"{{$cadayn->NumberkaMarkhaatiyaasha==='4' ? 'selected' : ""}}>4</option>
        <option value="5"{{$cadayn->NumberkaMarkhaatiyaasha==='5' ? 'selected' : ""}}>5</option>
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('NumberkaMarkhaatiyaasha')" />
</div>

    <h1 class="text-2xl font-semibold text-blue-600 border-b pb-2">Qeybta Mulkiyadda Dhulka ama Guriga</h1>


    <div id="witnessContainer">
 
 <div class="mb-12">
 
 <x-input-error class="mt-2" :messages="$errors->get('NumberkaMarkhaatiyaasha')" />
 <h2 class="text-xl font-medium mb-4 text-blue-500">Mulkiyadda Koowaad</h2>
 <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
     <div>
         <x-input-label for="name1" :value="__('Name1')" />
         <x-text-input id="name1" name="name1" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->name1 }}" />
         <x-input-error class="mt-2" :messages="$errors->get('name1')" />
     </div>
     <div>
         <x-input-label for="phone1" :value="__('Phone1')" />
         <x-text-input id="phone1" name="phone1" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->phone1 }}" />
         <x-input-error class="mt-2" :messages="$errors->get('phone1')" />
     </div>
     <div>
         <x-input-label for="image1" :value="__('Image1(Optional)')" />
         <x-text-input id="image1" name="image1" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->image1 }}" />
         <x-input-error class="mt-2" :messages="$errors->get('image1')" />
     </div>
    
 </div>
 </div>
 
 <!-- Second Witness Section -->
 <div class="mb-12">
 <h2 class="text-xl font-medium mb-4 text-blue-500">Mulkiyadda Labaad</h2>
 <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
     <div>
         <x-input-label for="name2" :value="__('Name2(Optional)')" />
         <x-text-input id="name2" name="name2" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->name2 }}" />
         <x-input-error class="mt-2" :messages="$errors->get('name2')" />
     </div>
     <div>
         <x-input-label for="phone2" :value="__('Phone2(Optional)')" />
         <x-text-input id="phone2" name="phone2" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->phone2 }}" />
         <x-input-error class="mt-2" :messages="$errors->get('phone2')" />
     </div>
     <div>
         <x-input-label for="image2" :value="__('Image2(Optional)')" />
         <x-text-input id="image2" name="image2" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->image2 }}" />
         <x-input-error class="mt-2" :messages="$errors->get('image2')" />
     </div>
   
 </div>
 </div>
 
 <!-- Third Witness Section -->
 <div>
 <h2 class="text-xl font-medium mb-4 text-blue-500">Mulkiyadda Saddexaad</h2>
 <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
     <div>
         <x-input-label for="name3" :value="__('Name3(Optional)')" />
         <x-text-input id="name3" name="name3" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->name3 }}" />
         <x-input-error class="mt-2" :messages="$errors->get('name3')" />
     </div>
     <div>
         <x-input-label for="phone3" :value="__('Phone3(Optional)')" />
         <x-text-input id="phone3" name="phone3" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->phone3 }}" />
         <x-input-error class="mt-2" :messages="$errors->get('phone3')" />
     </div>
     <div>
         <x-input-label for="image3" :value="__('Image3(Optional)')" />
         <x-text-input id="image3" name="image3" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->image3 }}" />
         <x-input-error class="mt-2" :messages="$errors->get('image3')" />
     </div>
   
 </div>
 </div>
 
 <div>
 <h2 class="text-xl font-medium mb-4 text-blue-500">Mulkiyadda  Afaraad</h2>
 <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
     <div>
         <x-input-label for="name4" :value="__('Name4(Optional)')" />
         <x-text-input id="name4" name="name4" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->name4 }}" />
         <x-input-error class="mt-2" :messages="$errors->get('name4')" />
     </div>
     <div>
         <x-input-label for="phone4" :value="__('Phone4(Optional)')" />
         <x-text-input id="phone4" name="phone4" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->phone4 }}" />
         <x-input-error class="mt-2" :messages="$errors->get('phone4')" />
     </div>
     <div>
         <x-input-label for="image4" :value="__('Image4(Optional)')" />
         <x-text-input id="image4" name="image4" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->image4 }}" />
         <x-input-error class="mt-2" :messages="$errors->get('image4')" />
     </div>
     
 </div>
 </div>
 
 <div>
 <h2 class="text-xl font-medium mb-4 text-blue-500">Mulkiyadda Shanaad</h2>
 <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
     <div>
         <x-input-label for="name5" :value="__('Name5(Optional)')" />
         <x-text-input id="name5" name="name5" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->name5 }}" />
         <x-input-error class="mt-2" :messages="$errors->get('name5')" />
     </div>
     <div>
         <x-input-label for="phone5" :value="__('Phone5(Optional)')" />
         <x-text-input id="phone5" name="phone5" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->phone5 }}" />
         <x-input-error class="mt-2" :messages="$errors->get('phone5')" />
     </div>
     <div>
         <x-input-label for="image5" :value="__('Image5(Optional)')" />
         <x-text-input id="image5" name="image5" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->image5 }}" />
         <x-input-error class="mt-2" :messages="$errors->get('image5')" />
     </div>
    
 </div>
 </div>
 </div>
 
    


    <h1 class="text-2xl font-semibold text-blue-600 border-b pb-2">Qebta Xogta Gaariga</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
       

      
 <div>
            <x-input-label for="NoocaGaariga" :value="__('NoocaGaariga')" />
            <x-text-input id="NoocaGaariga" name="NoocaGaariga" type="text" class="w-full" value="{{$cadayn->NoocaGaariga }}" />
            <x-input-error :messages="$errors->get('NoocaGaariga')" />
        </div>
      


        <div>
            <x-input-label for="Midabkiisa" :value="__('Midabkiisa')" />
            <x-text-input id="Midabkiisa" name="Midabkiisa" type="text" class="w-full" value="{{$cadayn->Midabkiisa }}" />
            <x-input-error :messages="$errors->get('Midabkiisa')" />
        </div>

        <div>
            <x-input-label for="Midabkkiisaafsomali" :value="__('Midabkkiisaafsomali')" />
            <x-text-input id="Midabkkiisaafsomali" name="Midabkkiisaafsomali" type="text" class="w-full" value="{{$cadayn->Midabkkiisaafsomali }}" />
            <x-input-error :messages="$errors->get('Midabkkiisaafsomali')" />
        </div>

        <div>
            <x-input-label for="Taarikadiisa" :value="__('Taarikadiisa')" />
            <x-text-input id="Taarikadiisa" name="Taarikadiisa" type="text" class="w-full" value="{{ $cadayn->Taarikadiisa }}" />
            <x-input-error :messages="$errors->get('Taarikadiisa')" />
        </div>

        <div>
            <x-input-label for="Sanadka" :value="__('Sanadka')" />
            <x-text-input id="Sanadka" name="Sanadka" type="text" class="w-full" value="{{ $cadayn->Sanadka }}" />
            <x-input-error :messages="$errors->get('Sanadka')" />
        </div>

        <div>
            <x-input-label for="VinNumber" :value="__('Vin Number')" />
            <x-text-input id="VinNumber" name="VinNumber" type="text" class="w-full" value="{{ $cadayn->VinNumber}}" />
            <x-input-error :messages="$errors->get('VinNumber')" />
        </div>


















        
    </div>

  

    

    <h1 class="text-2xl font-semibold mt-12 mb-6 text-blue-600 ">Qeybta Markhaatiyaasha</h1>

<!-- Section -->


<!-- Witness Sections Placeholder -->
<!-- Witness Sections Placeholder -->
<div id="witnessContainer">
 
<div class="mb-12">

<x-input-error class="mt-2" :messages="$errors->get('NumberkaMarkhaatiyaasha')" />
<h2 class="text-xl font-medium mb-4 text-blue-500">Markhaatiga Koowaad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="FirstWitnessName" :value="__('Name')" />
        <x-text-input id="FirstWitnessName" name="oneWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->oneWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessName')" />
    </div>
    <div>
        <x-input-label for="oneWitnessPhone" :value="__('Phone')" />
        <x-text-input id="oneWitnessPhone" name="oneWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->oneWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="FirtsWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="oneWitnessImage" name="oneWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->oneWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessImage')" />
    </div>
    <div>
        <x-input-label for="oneWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="oneWitnessAddress" name="oneWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->oneWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('oneWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="oneWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="oneWitnessDocument" name="oneWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->oneWitnessDocument }}" />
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
        <x-text-input id="twoWitnessName" name="twoWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->twoWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessName')" />
    </div>
    <div>
        <x-input-label for="twoWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="twoWitnessPhone" name="twoWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->twoWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="twoWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="twoWitnessImage" name="twoWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->twoWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessImage')" />
    </div>
    <div>
        <x-input-label for="twoWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="twoWitnessAddress" name="twoWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->twoWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('twoWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="twoWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="twoWitnessDocument" name="twoWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->twoWitnessDocument }}" />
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
        <x-text-input id="threeWitnessName" name="threeWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->threeWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessName')" />
    </div>
    <div>
        <x-input-label for="threeWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="threeWitnessPhone" name="threeWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->threeWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="threeWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="threeWitnessImage" name="threeWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->threeWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessImage')" />
    </div>
    <div>
        <x-input-label for="threeWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="threeWitnessAddress" name="threeWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->threeWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="threeWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="threeWitnessDocument" name="threeWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->threeWitnessDocument }}" />
        <x-input-error class="mt-2" :messages="$errors->get('threeWitnessDocument')" />
    </div>
</div>
</div>

<div>
<h2 class="text-xl font-medium mb-4 text-blue-500">Markhaatiga Afaraad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="fourWitnessName" :value="__('Name(Optional)')" />
        <x-text-input id="fourWitnessName" name="fourWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->fourWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessName')" />
    </div>
    <div>
        <x-input-label for="fourWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="fourWitnessPhone" name="fourWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->fourWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="fourWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="fourWitnessImage" name="fourWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->fourWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessImage')" />
    </div>
    <div>
        <x-input-label for="fourWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="fourWitnessAddress" name="fourWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->fourWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="fourWitnessDocument" :value="__('Passport(Optional)')" />
        <x-text-input id="fourWitnessDocument" name="fourWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->fourWitnessDocument }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fourWitnessDocument')" />
    </div>
</div>
</div>

<div>
<h2 class="text-xl font-medium mb-4 text-blue-500">Markhaatiga Shanaad</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
        <x-input-label for="fiveWitnessName" :value="__('Name(Optional)')" />
        <x-text-input id="fiveWitnessName" name="fiveWitnessName" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->fiveWitnessName }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessName')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessPhone" :value="__('Phone(Optional)')" />
        <x-text-input id="fiveWitnessPhone" name="fiveWitnessPhone" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->fiveWitnessPhone }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessPhone')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessImage" :value="__('Image(Optional)')" />
        <x-text-input id="fiveWitnessImage" name="fiveWitnessImage" type="file" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->fiveWitnessImage }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessImage')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessAddress" :value="__('Address(Optional)')" />
        <x-text-input id="fiveWitnessAddress" name="fiveWitnessAddress" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->fiveWitnessAddress }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessAddress')" />
    </div>
    <div>
        <x-input-label for="fiveWitnessDocument" :value="__('passport(Optional)')" />
        <x-text-input id="fiveWitnessDocument" name="fiveWitnessDocument" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400" value="{{ $cadayn->fiveWitnessDocument }}" />
        <x-input-error class="mt-2" :messages="$errors->get('fiveWitnessDocument')" />
    </div>
</div>
</div>
</div>


    <h1 class="text-2xl font-semibold mb-4 text-blue-600">Xogta Nootaayada</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label for="QiimahaNootaayada" :value="__('Qiimaha Nootaayada')" />
            <x-text-input id="QiimahaNootaayada" name="QiimahaNootaayada" type="text" class="mt-1 block w-full p-3 border rounded-lg shadow-sm focus:ring-blue-400" value="{{ $cadayn->QiimahaNootaayada }}" />
            <x-input-error :messages="$errors->get('QiimahaNootaayada')" />
        </div>

        <div>
            <x-input-label for="DateNotaayoCadayn" :value="__('Taariikhda Nootaayada')" />
            <x-text-input id="DateNotaayoCadayn" name="DateNotaayoCadayn" type="date" class="mt-1 block w-full p-3 border rounded-lg shadow-sm focus:ring-blue-400" value="{{ $cadayn->DateNotaayoCadayn }}" />
            <x-input-error :messages="$errors->get('DateNotaayoCadayn')" />
        </div>
    </div>

    <div class="mt-6 text-center">
        <x-primary-button class="mt-5 w-full text-center">{{ __('Update') }}</x-primary-button>
    </div>





    </form>

   




      
    </x-section>
</x-app-layout>