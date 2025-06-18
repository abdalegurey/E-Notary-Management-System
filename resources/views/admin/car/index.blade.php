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
                
            <h4 class="text-md text-slate-700">Data Entry Of Car Management</h4>
            <a href="{{route("admin.cars.create")}}" class="text-md text-blue-900 hover:underline">Add new</a>
        </div>
                <div class="overflow-x-auto max-w-full">
                    <table class="min-w-full table-auto border-collapse shadow-lg rounded-lg border">
                        <thead class="py-5 text-white">
                        <tr class="bg-blue-600 text-left text-xs font-semibold uppercase tracking-widest text-white py-10">
                            <x-th>ID</x-th>
                            <x-th>Tix</x-th>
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
                            <x-th>NoocaGaariga</x-th>
                             <x-th>Color</x-th>
                            <x-th>Midabkiisa</x-th>
                            <x-th>SerialNo</x-th>
                            <x-th>price</x-th>
                            <x-th>Lacagtii Afsomali</x-th>
        
                          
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
                        @forelse ($cars as $car)
                           <tr>
                           <x-td>{{ $car->id}}</x-td>
                           <x-td>{{  $car->Tix }}</x-td>
                           <x-td>{{  $car->BuyerName }}</x-td>
                           <x-td>{{  $car->AddressBuyer }}</x-td>

                           <x-td>{{  $car->DocumentBuyer }}</x-td>

                           <x-td>{!! $car->ImageBuyer ? '<img src="' . asset($car->ImageBuyer) . '" alt="Buyer Image" width="100px" height="100px">' : '' !!}</x-td>
                        
                          
                           <x-td>{{  $car->SellerName }}</x-td>
                           <x-td>{{  $car->PhoneBuyer }}</x-td>
                           <x-td>{{  $car->AddressSeller }}</x-td>
                           <x-td>{{  $car->DocumentSeller }}</x-td>
                          
                            
                           <x-td>{!! $car->ImageSeller ? '<img src="' . asset($car->ImageSeller) . '" alt="Seller Image" width="100px" height="100px">' : '' !!}</x-td>
                         
                           <x-td>{{  $car->PhoneSeller }}</x-td>
                           <x-td>{{  $car->NoocaGaariga }}</x-td>
                            <x-td>{{  $car->color }}</x-td>
                           <x-td>{{  $car->Midabkiisa }}</x-td>
                           <x-td>{{  $car->SerialNo }}</x-td>
                           <x-td>{{  $car->price }}</x-td>
                           <x-td>{{  $car->LacagtiiAfsomali }}</x-td>
                      
                           

                          
                           <x-td>{{  $car->oneWitnessName }}</x-td>
                           <x-td>{{  $car->oneWitnessPhone }}</x-td>
                           <x-td>{!! $car->oneWitnessImage ? '<img src="' . asset($car->oneWitnessImage) . '" alt="one Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $car->oneWitnessAddress }}</x-td>
                           <x-td>{{  $car->oneWitnessDocument }}</x-td>

                           <x-td>{{  $car->twoWitnessName }}</x-td>
                           <x-td>{{  $car->twoWitnessPhone }}</x-td>
                           <x-td>{!! $car->twoWitnessImage ? '<img src="' . asset($car->twoWitnessImage) . '" alt="" width="100px" height="100px">' : '' !!}
                           </x-td>
                           <x-td>{{  $car->twoWitnessAddress}}</x-td>
                           <x-td>{{  $car->twoWitnessDocument }}</x-td>

                           <x-td>{{  $car->threeWitnessName}}</x-td>
                           <x-td>{{  $car->threeWitnessPhone }}</x-td>
                           <x-td>{!! $car->threeWitnessImage ? '<img src="' . asset($car->threeWitnessImage) . '" alt="three Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $car->threeWitnessAddress}}</x-td>
                           <x-td>{{  $car->threeWitnessDocument }}</x-td>

                           <x-td>{{  $car->fourWitnessName}}</x-td>
                           <x-td>{{  $car->fourWitnessPhone}}</x-td>
                           <x-td>{!! $car->fourWitnessImage ? '<img src="' . asset($car->fourWitnessImage) . '" alt="Third Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $car->fourWitnessAddress}}</x-td>
                           <x-td>{{  $car->fourWitnessDocument }}</x-td>

                           <x-td>{{  $car->fiveWitnessName}}</x-td>
                           <x-td>{{  $car->fiveWitnessPhone }}</x-td>
                           <x-td>{!! $car->fiveWitnessImage ? '<img src="' . asset($car->fiveWitnessImage) . '" alt="Third Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $car->fiveWitnessAddress}}</x-td>
                           <x-td>{{  $car->fiveWitnessDocument }}</x-td>


                           <x-td>{{  $car->QiimahaNootaayada }}</x-td>
                           <x-td>{{  $car->DateNotaayoCar }}</x-td>

                           <x-td>{{  $car->created_at }}</x-td>
                           <x-td>{{  $car->updated_at }}</x-td>
                           <x-td>
    <a href="{{ route("admin.Document", ['id' => $car->id]) }}" target="_blank" class="text-blue-900">
        Docs
    </a>
</x-td>

                           <x-td><a href="{{route("admin.cars.edit",$car->id)}} "  class="text-blue-900 ">Edit</a></x-td>
<x-td>
                       

<form method="POST" action="{{route("admin.cars.destroy",$car->id)}}">
          @csrf
          @method("DELETE")
            <x-danger-button>Delete</x-danger-button>
            </form>
          

          </x-td>
                           @empty
                    <tr>
                        <td colspan="3" class="text-center">No Car found.</td>
                    </tr>
                @endforelse


                         
                           
                            
                            
                            <!-- More rows can be added here -->
                        </tbody>

                       
                    </table>
                </div>

             
            </div>
            <div class="p-4">
<p> {{ $cars->links()}} </p>
        </div>
        </div>
    </div>
</x-app-layout>
