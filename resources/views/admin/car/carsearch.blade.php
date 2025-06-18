<x-app-layout>
  
        <div class="container max-w-7xl p-6">
            <!-- Search Section -->
            <div class="bg-white p-4 shadow rounded-lg mb-6">
                <form method="GET" action="{{ route('admin.Cars.search') }}" class="flex items-center">
                    <input 
                        type="text" 
                        name="query" 
                        id="query"
                        value="{{ old('query', $query ?? '') }}" 
                        placeholder="Search by Buyer Name..." 
                        class="border border-gray-300 rounded-l-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 w-full outline-none"
                    />
                    <button 
                        type="submit" 
                        class="bg-blue-600 text-white px-6 py-2 rounded-r-lg hover:bg-indigo-700 transition duration-300">
                        Search
                    </button>
                </form>
            </div>

            <!-- Results Table -->
            @if($carsearch->isNotEmpty())
                <div class="overflow-x-auto bg-white shadow rounded-lg">
                    <table class="min-w-full table-auto border-collapse border border-gray-200">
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
                            <x-th>Numberka oF markhaatiyaasha</x-th>
                          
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
                           





                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($carsearch as $car)
                                <tr class="hover:bg-gray-50">
                                <x-td>{{ $car->id}}</x-td>
                                <x-td>{{ $car->Tix}}</x-td>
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
                            <x-td>{{  $car->color }}</x-td>
                           <x-td>{{  $car->NoocaGaariga }}</x-td>
                           <x-td>{{  $car->Midabkiisa }}</x-td>
                           <x-td>{{  $car->SerialNo }}</x-td>
                           <x-td>{{  $car->price }}</x-td>
                          
                           <x-td>{{  $car->LacagtiiAfsomali }}</x-td>
                           <x-td>{{  $car->NumberkaMarkhaatiyaasha}}</x-td>
                           

                          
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
                           <x-td>{{  $car->FifthWitnessAddress}}</x-td>
                           <x-td>{{  $car->FifthWitnessDocument }}</x-td>
                           <x-td>{{  $car->QiimahaNootaayada }}</x-td>
                           <x-td>{{  $car->DateNotaayoCar }}</x-td>

                           <x-td>{{  $car->created_at }}</x-td>
                           <x-td>{{  $car->updated_at }}</x-td>
                         
                                    <x-td>
                                        <a 
                                            href="{{ route('admin.Cars.search.results', $car->id) }}" 
                                            class="text-blue-600 hover:underline"  target="_blank">
                                            Docs
                                        </a>
                                    </x-td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-center mt-4">No results found for Car.</p>
            @endif
        </div>



        <script>




        </script>

</x-app-layout>
