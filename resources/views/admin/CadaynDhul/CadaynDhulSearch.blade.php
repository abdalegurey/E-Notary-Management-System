<x-app-layout>
  
        <div class="container max-w-7xl p-6">
            <!-- Search Section -->
            <div class="bg-white p-4 shadow rounded-lg mb-6">
                <form method="GET" action="{{ route("admin.cadaynDhul.search") }}" class="flex items-center">
                    <input 
                        type="text" 
                        name="query" 
                        id="query"
                        value="{{ old('query', $query ?? '') }}" 
                        placeholder="Raadi magaca   qofka iska leh guriga ama dhulka " 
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
            @if( $Cadayns->isNotEmpty())
                <div class="overflow-x-auto bg-white shadow rounded-lg">
                    <table class="min-w-full table-auto border-collapse border border-gray-200">
                    <thead class="py-5 text-white">
                        <tr class="bg-blue-600 text-left text-xs font-semibold uppercase tracking-widest text-white py-10">
                            <x-th>ID</x-th>
                            <x-th>Tix</x-th>

                            <x-th>Name1</x-th>
                           
                            <x-th>Phone1</x-th>
                            <x-th>image1</x-th>


                            <x-th>Name2</x-th>
                            <x-th>phone2</x-th>
                         
                            <x-th>image2</x-th>
                            <x-th>Name3</x-th>
                            <x-th>phone3</x-th>
                            <x-th>image3</x-th>
                            <x-th>Name4</x-th>
                            <x-th>Phone4</x-th>
                            <x-th>image4</x-th>
                            <x-th>Name5</x-th>
                            <x-th>phone5</x-th>
                            <x-th>image5</x-th>
                           
                            <x-th>Magaalada</x-th>
                            <x-th>xaafadda</x-th>
                            <x-th>Laanta</x-th>

                            <x-th>Zone</x-th>


                            <x-th>Width</x-th>
                            <x-th>length</x-th>
                            <x-th>Area</x-th>





                            <x-th>Type</x-th>
                            <x-th>qolalka</x-th>
                            <x-th>suuliyaasha</x-th>
                            <x-th>jikooyinka</x-th>
                            <x-th>Deyr</x-th>




                          
                           
                           








                           
                          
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
                        @forelse ($Cadayns as $cadayn)
                           <tr>
                           <x-td>{{ $cadayn->id}}</x-td>
                           <x-td>{{ $cadayn->Tix}}</x-td>

                           <x-td>{{  $cadayn->name1 }}</x-td>
                           <x-td>{{  $cadayn->phone1 }}</x-td>
                           <x-td>{!! $cadayn->image1 ? '<img src="' . asset($cadayn->image1) . '" alt="First Witness Image" width="200px" height="200px">' : '' !!}</x-td>

                           <x-td>{{  $cadayn->name2 }}</x-td>
                           <x-td>{{  $cadayn->phone2 }}</x-td>
                           <x-td>{!! $cadayn->image2 ? '<img src="' . asset($cadayn->image2) . '" alt="First Witness Image" width="200px" height="200px">' : '' !!}</x-td>
                           <x-td>{{  $cadayn->name3 }}</x-td>
                           <x-td>{{  $cadayn->phone3 }}</x-td>
                           <x-td>{!! $cadayn->image3 ? '<img src="' . asset($cadayn->image3) . '" alt="First Witness Image" width="200px" height="200px">' : '' !!}</x-td>
                           <x-td>{{  $cadayn->name4 }}</x-td>
                           <x-td>{{  $cadayn->phone4 }}</x-td>
                           <x-td>{!! $cadayn->image4 ? '<img src="' . asset($cadayn->image4) . '" alt="First Witness Image" width="200px" height="200px">' : '' !!}</x-td>
                           <x-td>{{  $cadayn->name5 }}</x-td>
                           <x-td>{{  $cadayn->phone5 }}</x-td>
                           <x-td>{!! $cadayn->image5 ? '<img src="' . asset($cadayn->image5) . '" alt="First Witness Image" width="200px" height="200px">' : '' !!}</x-td>








                           <x-td>{{  $cadayn->magaalada }}</x-td>
                         
                         
                        
                          
                          
                     
                          
                            
                          
                          
                          
                          
                         
                          
                         
                           <x-td>{{  $cadayn->Xafadda }}</x-td>
                           <x-td>{{  $cadayn->laanta}}</x-td>
                           <x-td>{{  $cadayn->Zone}}</x-td>

                           <x-td>{{  $cadayn->width }}m</x-td>
                           <x-td>{{  $cadayn->height}}m</x-td>
                           <x-td>{{  $cadayn->Area}}m²</x-td>

                           <x-td>{{  $cadayn->Type }}</x-td>
                           <x-td>{{  $cadayn->qolalka }}qolal</x-td>
                           <x-td>{{  $cadayn->suuliyaasha }}suuli</x-td>
                           <x-td>{{  $cadayn->jikooyinka }}jiko</x-td>
                           <x-td>{{  $cadayn->Deyr ==='Yes' ? "Deyr ayuu leeyahay Gurigaan" : "Deyr malahan Gurigaan" }}</x-td>

                         

                          


                          
                          
                           

                          
                           <x-td>{{  $cadayn->oneWitnessName }}</x-td>
                           <x-td>{{  $cadayn->oneWitnessPhone }}</x-td>
                           <x-td>{!! $cadayn->oneWitnessImage ? '<img src="' . asset($cadayn->oneWitnessImage) . '" alt="one Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $cadayn->oneWitnessAddress }}</x-td>
                           <x-td>{{  $cadayn->oneWitnessDocument }}</x-td>

                           <x-td>{{  $cadayn->twoWitnessName }}</x-td>
                           <x-td>{{  $cadayn->twoWitnessPhone }}</x-td>
                           <x-td>{!! $cadayn->twoWitnessImage ? '<img src="' . asset($cadayn->twoWitnessImage) . '" alt="" width="100px" height="100px">' : '' !!}
                           </x-td>
                           <x-td>{{  $cadayn->twoWitnessAddress}}</x-td>
                           <x-td>{{  $cadayn->twoWitnessDocument }}</x-td>

                           <x-td>{{  $cadayn->threeWitnessName}}</x-td>
                           <x-td>{{  $cadayn->threeWitnessPhone }}</x-td>
                           <x-td>{!! $cadayn->threeWitnessImage ? '<img src="' . asset($cadayn->threeWitnessImage) . '" alt="three Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $cadayn->threeWitnessAddress}}</x-td>
                           <x-td>{{  $cadayn->threeWitnessDocument }}</x-td>

                           <x-td>{{  $cadayn->fourWitnessName}}</x-td>
                           <x-td>{{  $cadayn->fourWitnessPhone}}</x-td>
                           <x-td>{!! $cadayn->fourWitnessImage ? '<img src="' . asset($cadayn->fourWitnessImage) . '" alt="Third Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $cadayn->fourWitnessAddress}}</x-td>
                           <x-td>{{  $cadayn->fourWitnessDocument }}</x-td>

                           <x-td>{{  $cadayn->fiveWitnessName}}</x-td>
                           <x-td>{{  $cadayn->fiveWitnessPhone }}</x-td>
                           <x-td>{!! $cadayn->fiveWitnessImage ? '<img src="' . asset($cadayn->fiveWitnessImage) . '" alt="Third Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $cadayn->fiveWitnessAddress}}</x-td>
                           <x-td>{{  $cadayn->fiveWitnessDocument }}</x-td>


                           <x-td>{{  $cadayn->QiimahaNootaayada }}</x-td>
                           <x-td>{{  $cadayn->DateNotaayoCadayn}}</x-td>

                           <x-td>{{  $cadayn->created_at }}</x-td>
                           <x-td>{{  $cadayn->updated_at }}</x-td>
                           <x-td>
    <a href="" target="_blank" class="text-blue-900">
  <a href="{{ route("admin.cadaynDhul.search.results",['id' => $cadayn->id]) }}"  target="_blank" >Docs</a>
    </a>
</x-td>

                          
                           @empty
                    <tr>
                        <td colspan="3" class="text-center">No Cadayn Dhul ama Guri found.</td>
                    </tr>
                @endforelse


                         
                           
                            
                            
                            <!-- More rows can be added here -->
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-center mt-4">No results found for Cadayn Dhul .</p>
            @endif
        </div>




</x-app-layout>
