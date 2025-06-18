<x-app-layout>
  
        <div class="container max-w-7xl p-6">
            <!-- Search Section -->
            <div class="bg-white p-4 shadow rounded-lg mb-6">
                <form method="GET" action="{{ route("admin.Earth.search") }}" class="flex items-center">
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
            @if($earthsearch->isNotEmpty())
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
                            





                            </tr>
                        </thead>
                        <tbody class="bg-white">
                        @foreach ($earthsearch as $earth)
                           <tr>
                           <x-td>{{ $earth->id}}</x-td>
                           <x-td>{{ $earth->Tix}}</x-td>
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

                          

@endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-center mt-4">No results found for Earth.</p>
            @endif
        </div>



        <script>




        </script>

</x-app-layout>
