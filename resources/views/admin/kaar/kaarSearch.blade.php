<x-app-layout>
  
        <div class="container max-w-7xl p-6">
            <!-- Search Section -->
            <div class="bg-white p-4 shadow rounded-lg mb-6">
                <form method="GET" action="{{ route("admin.Kaar.search") }}" class="flex items-center">
                    <input 
                        type="text" 
                        name="query" 
                        id="query"
                        value="{{ old('query', $query ?? '') }}" 
                        placeholder="Raadi magaca   Iibiyaha Kaarka " 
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
            @if( $kaarsearch->isNotEmpty())
                <div class="overflow-x-auto bg-white shadow rounded-lg">
                    <table class="min-w-full table-auto border-collapse border border-gray-200">
                    <thead class="py-5 text-white">
                        <tr class="bg-blue-600 text-left text-xs font-semibold uppercase tracking-widest text-white py-10">
                            <x-th>ID</x-th>
                            <x-th>Tix</x-th>

                            <x-th>BuyerName</x-th>
                           
                            <x-th>PhoneBuyer</x-th>
                            <x-th>ImageBuyer</x-th>
                         
                            <x-th>SellerName</x-th>
                           
                            <x-th>ImageSeller</x-th>
                          
                            <x-th>Tye</x-th>
                            <x-th>shirkaddaKaarka</x-th>
                            <x-th>shirkaddaKaarNumber</x-th>
                            <x-th>shirkaddaKaarAddress</x-th>
                           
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
                        @forelse ($kaarsearch as $kaar)
                           <tr>
                           <x-td>{{ $kaar->id}}</x-td>
                           <x-td>{{ $kaar->Tix}}</x-td>
                           <x-td>{{  $kaar->BuyerName }}</x-td>
                           <x-td>{{  $kaar->PhoneBuyer }}</x-td>
                     
                         

                           <x-td>{!! $kaar->ImageBuyer ? '<img src="' . asset($kaar->ImageBuyer) . '" alt="Buyer Image" width="100px" height="100px">' : '' !!}</x-td>
                        
                          
                           <x-td>{{  $kaar->SellerName }}</x-td>
                         
                       
                     
                          
                            
                           <x-td>{!! $kaar->ImageSeller ? '<img src="' . asset($kaar->ImageSeller) . '" alt="Seller Image" width="100px" height="100px">' : '' !!}</x-td>
                         
                           <x-td>{{  $kaar->shirkaddaKaarka }}</x-td>
                           <x-td>{{  $kaar->shirkaddaKaarNumber }}</x-td>
                           <x-td>{{  $kaar->shirkaddaKaarAddress }}</x-td>
                          
                           

                          
                          
                         
<x-td>{{  $kaar->oneWitnessName }}</x-td>
                           <x-td>{{  $kaar->oneWitnessPhone }}</x-td>
                           <x-td>{!! $kaar->oneWitnessImage ? '<img src="' . asset($kaar->oneWitnessImage) . '" alt="one Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $kaar->oneWitnessAddress }}</x-td>
                           <x-td>{{  $kaar->oneWitnessDocument }}</x-td>

                           <x-td>{{  $kaar->twoWitnessName }}</x-td>
                           <x-td>{{  $kaar->twoWitnessPhone }}</x-td>
                           <x-td>{!! $kaar->twoWitnessImage ? '<img src="' . asset($kaar->twoWitnessImage) . '" alt="" width="100px" height="100px">' : '' !!}
                           </x-td>
                           <x-td>{{  $kaar->twoWitnessAddress}}</x-td>
                           <x-td>{{  $kaar->twoWitnessDocument }}</x-td>

                           <x-td>{{  $kaar->threeWitnessName}}</x-td>
                           <x-td>{{  $kaar->threeWitnessPhone }}</x-td>
                           <x-td>{!! $kaar->threeWitnessImage ? '<img src="' . asset($kaar->threeWitnessImage) . '" alt="three Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $kaar->threeWitnessAddress}}</x-td>
                           <x-td>{{  $kaar->threeWitnessDocument }}</x-td>

                           <x-td>{{  $kaar->fourWitnessName}}</x-td>
                           <x-td>{{  $kaar->fourWitnessPhone}}</x-td>
                           <x-td>{!! $kaar->fourWitnessImage ? '<img src="' . asset($kaar->fourWitnessImage) . '" alt="Third Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $kaar->fourWitnessAddress}}</x-td>
                           <x-td>{{  $kaar->fourWitnessDocument }}</x-td>

                           <x-td>{{  $kaar->fiveWitnessName}}</x-td>
                           <x-td>{{  $kaar->fiveWitnessPhone }}</x-td>
                           <x-td>{!! $kaar->fiveWitnessImage ? '<img src="' . asset($kaar->fiveWitnessImage) . '" alt="Third Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $kaar->fiveWitnessAddress}}</x-td>
                           <x-td>{{  $kaar->fiveWitnessDocument }}</x-td>

                           <x-td>{{  $kaar->QiimahaNootaayada }}</x-td>
                           <x-td>{{  $kaar->DateNotaayokaar }}</x-td>

                           <x-td>{{  $kaar->created_at }}</x-td>
                           <x-td>{{  $kaar->updated_at }}</x-td>
                           <x-td>
    <a href="{{ route("admin.Kaar.search.results", ['id' => $kaar->id]) }}" target="_blank" class="text-blue-900">
        Docs
    </a>
</x-td>

                         
                           @empty
                    <tr>
                        <td colspan="3" class="text-center">No kaar found.</td>
                    </tr>
                @endforelse


                         
                           
                            
                            
                            <!-- More rows can be added here -->
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-center mt-4">No results found for Kaar.</p>
            @endif
        </div>




</x-app-layout>
