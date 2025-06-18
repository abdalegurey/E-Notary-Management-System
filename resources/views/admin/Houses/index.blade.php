<x-app-layout>
    

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="text-md text-slate-700">
                <h1><x-success /></h1>
                </div>
            <div class="flex justify-between p-2">
                
            <h4 class="text-md text-slate-700">Data Entry Of Houses  Management</h4>
            <a href="{{route("admin.Houses.create")}}" class="text-md text-blue-900 hover:underline">Add new</a>
        </div>
                <div class="overflow-x-auto max-w-full">
                    <table class="min-w-full table-auto border-collapse shadow-lg rounded-lg border">
                        <thead class="py-5 text-white">
                        <tr class="bg-blue-600 text-left text-xs font-semibold uppercase tracking-widest text-white py-10">
                            <x-th>ID</x-th>
                            <x-th>BuyerName</x-th>
                            <x-th>AddressBuyer</x-th>
                            <x-th>DocumentBuyer</x-th>
                            <x-th>ImageBuyer</x-th>
                            <x-th>PhoneBuyer</x-th>
                            <x-th>SellerName</x-th>
                            <x-th>AddressSeller</x-th>
                            <x-th>DocumentSeller</x-th>
                            <x-th>ImageSeller</x-th>
                            <x-th>PhoneSeller</x-th>
                            <x-th>Addresska Guriga</x-th>
                            <x-th>Laanta</x-th>
                            <x-th>Description</x-th>
                            <x-th>Degmada</x-th>
                            <x-th>Dherer</x-th>
                            <x-th>Ballaca</x-th>
                            <x-th>Bedka Dhulka</x-th>
                            <x-th>Qiimaha Guriga</x-th>
                            <x-th>Lacagtii Afsomali ah</x-th>

                            <x-th>qolalka</x-th>
                            <x-th>suuliyaasha</x-th>
                            <x-th>jikooyinka</x-th>
                            <x-th>Deyr</x-th>
                            <x-th>Superlogo</x-th>

                            <x-th>  Berri</x-th>
                            <x-th>Waqooyi</x-th>
                            <x-th>Galbeed</x-th>
                            <x-th>Koonfur</x-th>
                         
                            <x-th>FirstWitnessName</x-th>
                            <x-th>FirstWitnessPhone</x-th>
                            <x-th>firtsWitnessImage</x-th>
                            <x-th>FirstWitnessAddress</x-th>
                            <x-th>firtsWitnessDocument</x-th>
                            <x-th>SecondWitnessName</x-th>
                            <x-th>SecondWitnessPhone</x-th>
                            <x-th>secondWitnessImage</x-th>
                            <x-th>SecondWitnessAddress</x-th>
                            <x-th>secondWitnessDocument</x-th>
                            <x-th>ThirdWitnessName</x-th>
                            <x-th>ThirdWitnessPhone</x-th>
                            <x-th>thirdWitnessImage</x-th>
                            <x-th>ThirdWitnessAddress</x-th>
                            <x-th>thirdWitnessDocument</x-th>

                                                        <x-th>FourthWitnessName</x-th>
                                                         <x-th>FourthWitnessPhone</x-th>
                                                         <x-th>FourthWitnessImage</x-th>
                                                         <x-th>FourthWitnessAddress</x-th>
                                                         <x-th>FourthWitnessDocument</x-th>
                                                         <x-th>FifthWitnessName</x-th>
                                                         <x-th>FifthWitnessPhone</x-th>
                                                         <x-th>FifthWitnessImage</x-th>
                                                         <x-th>FifthWitnessAddress</x-th>
                                                         <x-th>FifthWitnessDocument</x-th>
                            <x-th>QiimahaNootaayada</x-th>
                            <x-th>Dateka Nootaayada</x-th>
                            <x-th>Created_at</x-th>
                            <x-th>Updated_at</x-th>
                            <x-th>Docs</x-th>
                            <x-th>Edit</x-th>
                            <x-th>Delete</x-th>






                            </tr>
                        </thead>
                        <tbody class="bg-white">
                        @forelse ($Houses  as $house)
                           <tr>
                           <x-td>{{ $house->id}}</x-td>
                           <x-td>{{  $house->BuyerName }}</x-td>
                           <x-td>{{  $house->AddressBuyer }}</x-td>

                           <x-td>{{  $house->DocumentBuyer }}</x-td>

                           <x-td>{!! $house->ImageBuyer ? '<img src="' . asset($house->ImageBuyer) . '" alt="Buyer Image" width="100px" height="100px">' : '' !!}</x-td>
                        
                          
                           <x-td>{{  $house->SellerName }}</x-td>
                           <x-td>{{  $house->PhoneBuyer }}</x-td>
                           <x-td>{{  $house->AddressSeller }}</x-td>
                           <x-td>{{  $house->DocumentSeller }}</x-td>
                          
                            
                           <x-td>{!! $house->ImageSeller ? '<img src="' . asset($house->ImageSeller) . '" alt="Seller Image" width="100px" height="100px">' : '' !!}</x-td>
                         
                           <x-td>{{  $house->PhoneSeller }}</x-td>
                           <x-td>{{  $house->AdressGuriga }}</x-td>
                            <x-td>{{  $house->Laanta }}</x-td>
                            <x-td>{{  $house->Description }}</x-td>
                            <x-td>{{  $house->Degmada }}</x-td>
                           <x-td>{{  $house->width }}m</x-td>
                           <x-td>{{  $house->length }}m</x-td>
                           <x-td>{{ $house->Area }} m²
                           </x-td>
                           <x-td>{{  $house->QiimahaGuriga }}</x-td>
                           <x-td>{{  $house->LacagtiiAfsomali }}</x-td>

                           

                           <x-td>{{  $house->qolalka }}qolal</x-td>
                           <x-td>{{  $house->suuliyaasha }}suuli</x-td>
                           <x-td>{{  $house->jikooyinka }}jiko</x-td>
                           <x-td>{{  $house->Deyr ==='Yes' ? "Deyr ayuu leeyahay Gurigaan" : "Deyr malahan Gurigaan" }}</x-td>
                           <x-td>{{  $house->Superlogo }}</x-td>

                           <x-td>{{  $house->east }}</x-td>

                           

<x-td>{{  $house->north }}</x-td>
<x-td>{{  $house->west }}</x-td>
<x-td>{{  $house->south }}jiko</x-td>




                         
<x-td>{{  $house->oneWitnessName }}</x-td>
                           <x-td>{{  $house->oneWitnessPhone }}</x-td>
                           <x-td>{!! $house->oneWitnessImage ? '<img src="' . asset($house->oneWitnessImage) . '" alt="one Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $house->oneWitnessAddress }}</x-td>
                           <x-td>{{  $house->oneWitnessDocument }}</x-td>

                           <x-td>{{  $house->twoWitnessName }}</x-td>
                           <x-td>{{  $house->twoWitnessPhone }}</x-td>
                           <x-td>{!! $house->twoWitnessImage ? '<img src="' . asset($house->twoWitnessImage) . '" alt="" width="100px" height="100px">' : '' !!}
                           </x-td>
                           <x-td>{{  $house->twoWitnessAddress}}</x-td>
                           <x-td>{{  $house->twoWitnessDocument }}</x-td>

                           <x-td>{{  $house->threeWitnessName}}</x-td>
                           <x-td>{{  $house->threeWitnessPhone }}</x-td>
                           <x-td>{!! $house->threeWitnessImage ? '<img src="' . asset($house->threeWitnessImage) . '" alt="three Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $house->threeWitnessAddress}}</x-td>
                           <x-td>{{  $house->threeWitnessDocument }}</x-td>

                           <x-td>{{  $house->fourWitnessName}}</x-td>
                           <x-td>{{  $house->fourWitnessPhone}}</x-td>
                           <x-td>{!! $house->fourWitnessImage ? '<img src="' . asset($house->fourWitnessImage) . '" alt="Third Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $house->fourWitnessAddress}}</x-td>
                           <x-td>{{  $house->fourWitnessDocument }}</x-td>

                           <x-td>{{  $house->fiveWitnessName}}</x-td>
                           <x-td>{{  $house->fiveWitnessPhone }}</x-td>
                           <x-td>{!! $house->fiveWitnessImage ? '<img src="' . asset($house->fiveWitnessImage) . '" alt="Third Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $house->fiveWitnessAddress}}</x-td>
                           <x-td>{{  $house->fiveWitnessDocument }}</x-td>

                           <x-td>{{  $house->QiimahaNootaayada }}</x-td>
                           <x-td>{{  $house->DateNotaayoHouses }}</x-td>

                           <x-td>{{  $house->created_at }}</x-td>
                           <x-td>{{  $house->updated_at }}</x-td>
                           <x-td>
                           <a href="{{ route("admin.Houses.Document", ['id' => $house->id]) }}" target="_blank" class="text-blue-900">
        Docs
    </a>
</x-td>

                           <x-td><a href="{{route("admin.Houses.edit",$house->id)}} "  class="text-blue-900 ">Edit</a></x-td>
<x-td>
                       

<form method="POST" action="{{route("admin.Houses.destroy",$house->id)}}">
          @csrf
          @method("DELETE")
            <x-danger-button>Delete</x-danger-button>
            </form>
          

          </x-td>
                           @empty
                    <tr>
                        <td colspan="3" class="text-center">No Houses found.</td>
                    </tr>
                @endforelse


                         
                           
                            
                            
                            <!-- More rows can be added here -->
                        </tbody>

                       
                    </table>
                </div>

             
            </div>
            <div class="p-4">
<p> {{ $Houses ->links()}} </p>
        </div>
        </div>
    </div>


</x-app-layout>