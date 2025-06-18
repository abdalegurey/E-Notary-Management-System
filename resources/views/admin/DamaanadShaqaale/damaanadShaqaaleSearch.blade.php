<x-app-layout>
  
        <div class="container max-w-7xl p-6">
            <!-- Search Section -->
            <div class="bg-white p-4 shadow rounded-lg mb-6">
                <form method="GET" action="{{ route("admin.DamaanadShaqaale.search") }}" class="flex items-center">
                    <input 
                        type="text" 
                        name="query" 
                        id="query"
                        value="{{ old('query', $query ?? '') }}" 
                        placeholder="Raadi magaca   Damiinka, CompnayName, Magca Shaqaalaha Iyo Darafka Labaad " 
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
            @if( $Damaanads->isNotEmpty())
                <div class="overflow-x-auto bg-white shadow rounded-lg">
                    <table class="min-w-full table-auto border-collapse border border-gray-200">
                    <thead class="py-5 text-white">
                        <tr class="bg-blue-600 text-left text-xs font-semibold uppercase tracking-widest text-white py-10">
                            <x-th>ID</x-th>
                            <x-th>Tix</x-th>

                            <x-th>Magaca Damiinka</x-th>
                           
                            <x-th>Numberka Damiinka</x-th>
                          
                            <x-th>sawirka Damiinka</x-th>


                            <x-th>Magaca Shaqaalaha </x-th>
                           
                           <x-th>Sawirka Shaqaalaha</x-th>
                           <x-th>Magaca shaqaalaha Hooyadiis</x-th>
                           <x-th>Magaca Shirkadda</x-th>

                        
                           <x-th>Magaca Matalaha Shirkadda</x-th>
                            <x-th>Sawirka Matalaha Shirkadda </x-th>
                            <x-th>Titleka matalaha Shirkadda </x-th>






                            
                           







                           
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
                        @forelse ($Damaanads as $damaanad)
                           <tr>
                           <x-td>{{ $damaanad->id}}</x-td>
                           <x-td>{{ $damaanad->Tix}}</x-td>

                           <x-td>{{  $damaanad->MagacaDamiinka }}</x-td>
                           <x-td>{{  $damaanad->PhoneDaminka }}</x-td>
                          
                           <x-td>{!! $damaanad->sawirkaDamiin ? '<img src="' . asset($damaanad->sawirkaDamiin) . '" alt="First Witness Image" width="100px" height="100px">' : '' !!}</x-td>
                     
                         

                         
                        
                          
                           <x-td>{{  $damaanad->MagacaShaqaalaha }}</x-td>
                           
                           <x-td>{!! $damaanad->SawirkaShaqaalaha ? '<img src="' . asset($damaanad->SawirkaShaqaalaha) . '" alt="First Witness Image" width="100px" height="100px">' : '' !!}</x-td>
                       
                     
                          
                            
                          
                          
                          
                          
                           <x-td>{{  $damaanad->CompanyName}}</x-td>
                           <x-td>{{  $damaanad->MagacaMatalahaShirkadda }}</x-td>
                         
                           <x-td>{{  $damaanad->MagacaMatalahaShirkadda }}</x-td>
                          
                           <x-td>{!! $damaanad->sawirkaMatalahaShirkadda ? '<img src="' . asset($damaanad->sawirkaMatalahaShirkadda) . '" alt="First Witness Image" width="100px" height="100px">' : '' !!}</x-td>
                       
                         
                           <x-td>{{  $damaanad->TitlekaMatalahaShirkadda }}</x-td>
                          

                         
                          
                           

                          
                           <x-td>{{  $damaanad->oneWitnessName }}</x-td>
                           <x-td>{{  $damaanad->oneWitnessPhone }}</x-td>
                           <x-td>{!! $damaanad->oneWitnessImage ? '<img src="' . asset($damaanad->oneWitnessImage) . '" alt="one Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $damaanad->oneWitnessAddress }}</x-td>
                           <x-td>{{  $damaanad->oneWitnessDocument }}</x-td>

                           <x-td>{{  $damaanad->twoWitnessName }}</x-td>
                           <x-td>{{  $damaanad->twoWitnessPhone }}</x-td>

                           <x-td>{!! $damaanad->twoWitnessImage ? '<img src="' . asset($damaanad->twoWitnessImage) . '" alt="" width="100px" height="100px">' : '' !!}
                           </x-td>


                           <x-td>{{  $damaanad->twoWitnessAddress}}</x-td>
                           <x-td>{{  $damaanad->twoWitnessDocument }}</x-td>

                           <x-td>{{  $damaanad->threeWitnessName}}</x-td>
                           <x-td>{{  $damaanad->threeWitnessPhone }}</x-td>
                           <x-td>{!! $damaanad->threeWitnessImage ? '<img src="' . asset($damaanad->threeWitnessImage) . '" alt="three Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $damaanad->threeWitnessAddress}}</x-td>
                           <x-td>{{  $damaanad->threeWitnessDocument }}</x-td>

                           <x-td>{{  $damaanad->fourWitnessName}}</x-td>
                           <x-td>{{  $damaanad->fourWitnessPhone}}</x-td>
                           <x-td>{!! $damaanad->fourWitnessImage ? '<img src="' . asset($damaanad->fourWitnessImage) . '" alt="Third Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $damaanad->fourWitnessAddress}}</x-td>
                           <x-td>{{  $damaanad->fourWitnessDocument }}</x-td>

                           <x-td>{{  $damaanad->fiveWitnessName}}</x-td>
                           <x-td>{{  $damaanad->fiveWitnessPhone }}</x-td>
                           <x-td>{!! $damaanad->fiveWitnessImage ? '<img src="' . asset($damaanad->fiveWitnessImage) . '" alt="Third Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $damaanad->fiveWitnessAddress}}</x-td>
                           <x-td>{{  $damaanad->fiveWitnessDocument }}</x-td>


                           <x-td>{{  $damaanad->QiimahaNootaayada }}</x-td>
                           <x-td>{{  $damaanad->DateNotaayoDamaanad }}</x-td>

                           <x-td>{{  $damaanad->created_at }}</x-td>
                           <x-td>{{  $damaanad->updated_at }}</x-td>
                           <x-td>
  
  <a href="{{ route("admin.DamaanadShaqaale.search.results", ['id' => $damaanad->id]) }}"  target="_blank" >Docs</a>
    </a>
</x-td>

                          

                           @empty
                    <tr>
                        <td colspan="3" class="text-center">No Damaanad Shaqaale found.</td>
                    </tr>
                @endforelse


                         
                           
                            
                            
                            <!-- More rows can be added here -->
                        </tbody>

                    </table>
                </div>
            @else
                <p class="text-gray-500 text-center mt-4">No results found for Damaanad Shaqaale.</p>
            @endif
        </div>




</x-app-layout>
