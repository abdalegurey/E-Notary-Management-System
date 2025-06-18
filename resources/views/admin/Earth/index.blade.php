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
                
            <h4 class="text-md text-slate-700">Data Entry Of Earth Management</h4>
            <a href="{{route("admin.Earth.create")}}" class="text-md text-blue-900 hover:underline">Add new</a>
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
                            <x-th>Addresska Dhulka</x-th>
                            <x-th>Laanta</x-th>
                            <x-th>Description</x-th>
                            <x-th>Degmada</x-th>
                            <x-th>Dherer</x-th>
                            <x-th>Ballaca</x-th>
                            <x-th>Bedka Dhulka</x-th>
                            <x-th>Qiimaha Dhulka</x-th>
                            <x-th>Lacagtii afsomali ah</x-th>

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
                        @forelse ($Earths as $earth)
                           <tr>
                           <x-td>{{ $earth->id}}</x-td>
                           <x-td>{{  $earth->BuyerName }}</x-td>
                           <x-td>{{  $earth->AddressBuyer }}</x-td>

                           <x-td>{{  $earth->DocumentBuyer }}</x-td>

                           <x-td>{!! $earth->ImageBuyer ? '<img src="' . asset($earth->ImageBuyer) . '" alt="Buyer Image" width="100px" height="100px">' : '' !!}</x-td>
                        
                          
                           <x-td>{{  $earth->SellerName }}</x-td>
                           <x-td>{{  $earth->PhoneBuyer }}</x-td>
                           <x-td>{{  $earth->AddressSeller }}</x-td>
                           <x-td>{{  $earth->DocumentSeller }}</x-td>
                          
                            
                           <x-td>{!! $earth->ImageSeller ? '<img src="' . asset($earth->ImageSeller) . '" alt="Seller Image" width="100px" height="100px">' : '' !!}</x-td>
                         
                           <x-td>{{  $earth->PhoneSeller }}</x-td>
                           <x-td>{{  $earth->AdressDhulka }}</x-td>
                            <x-td>{{  $earth->Laanta }}</x-td>
                            <x-td>{{  $earth->Description }}</x-td>
                            <x-td>{{  $earth->Degmada }}</x-td>
                           <x-td>{{  $earth->width }}m</x-td>
                           <x-td>{{  $earth->length }}m</x-td>
                           <x-td>{{ $earth->Area }} m²
                           </x-td>
                           <x-td>{{  $earth->QiimahaDhulka }}</x-td>
                           <x-td>{{  $earth->LacagtiiAfsomali}}</x-td>

                           <x-td>{{  $earth->east }}</x-td>
                           <x-td>{{  $earth->north }}</x-td>
                           <x-td>{{  $earth->west }}</x-td>
                           <x-td>{{ $earth->south }} 
                           </x-td>
                           <x-td>{{  $earth->oneWitnessName }}</x-td>
                           <x-td>{{  $earth->oneWitnessPhone }}</x-td>
                           <x-td>{!! $earth->oneWitnessImage ? '<img src="' . asset($earth->oneWitnessImage) . '" alt="one Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $earth->oneWitnessAddress }}</x-td>
                           <x-td>{{  $earth->oneWitnessDocument }}</x-td>

                           <x-td>{{  $earth->twoWitnessName }}</x-td>
                           <x-td>{{  $earth->twoWitnessPhone }}</x-td>
                           <x-td>{!! $earth->twoWitnessImage ? '<img src="' . asset($earth->twoWitnessImage) . '" alt="" width="100px" height="100px">' : '' !!}
                           </x-td>
                           <x-td>{{  $earth->twoWitnessAddress}}</x-td>
                           <x-td>{{  $earth->twoWitnessDocument }}</x-td>

                           <x-td>{{  $earth->threeWitnessName}}</x-td>
                           <x-td>{{  $earth->threeWitnessPhone }}</x-td>
                           <x-td>{!! $earth->threeWitnessImage ? '<img src="' . asset($earth->threeWitnessImage) . '" alt="three Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $earth->threeWitnessAddress}}</x-td>
                           <x-td>{{  $earth->threeWitnessDocument }}</x-td>

                           <x-td>{{  $earth->fourWitnessName}}</x-td>
                           <x-td>{{  $earth->fourWitnessPhone}}</x-td>
                           <x-td>{!! $earth->fourWitnessImage ? '<img src="' . asset($earth->fourWitnessImage) . '" alt="Third Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $earth->fourWitnessAddress}}</x-td>
                           <x-td>{{  $earth->fourWitnessDocument }}</x-td>

                           <x-td>{{  $earth->fiveWitnessName}}</x-td>
                           <x-td>{{  $earth->fiveWitnessPhone }}</x-td>
                           <x-td>{!! $earth->fiveWitnessImage ? '<img src="' . asset($earth->fiveWitnessImage) . '" alt="Third Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $earth->fiveWitnessAddress}}</x-td>
                           <x-td>{{  $earth->fiveWitnessDocument }}</x-td>

                           <x-td>{{  $earth->QiimahaNootaayada }}</x-td>
                           <x-td>{{  $earth->DateNotaayoEarth }}</x-td>

                           <x-td>{{  $earth->created_at }}</x-td>
                           <x-td>{{  $earth->updated_at }}</x-td>
                           <x-td>
    <a href="" target="_blank" class="text-blue-900">
    <a href="{{ route("admin.Earth.Document", ['id' => $earth->id]) }}" target="_blank" class="text-blue-900">
        Docs
    </a>
    </a>
</x-td>

                           <x-td><a href="{{route("admin.Earth.edit",$earth->id)}} "  class="text-blue-900 ">Edit</a></x-td>
<x-td>
                       

<form method="POST" action="{{route("admin.Earth.destroy",$earth->id)}}">
          @csrf
          @method("DELETE")
            <x-danger-button>Delete</x-danger-button>
            </form>
          

          </x-td>
                           @empty
                    <tr>
                        <td colspan="3" class="text-center">No Earth found.</td>
                    </tr>
                @endforelse


                         
                           
                            
                            
                            <!-- More rows can be added here -->
                        </tbody>

                       
                    </table>
                </div>

             
            </div>
            <div class="p-4">
<p> {{ $Earths->links()}} </p>
        </div>
        </div>
    </div>


</x-app-layout>