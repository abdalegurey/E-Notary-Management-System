<x-app-layout>
  
        <div class="container max-w-7xl p-6">
            <!-- Search Section -->
            <div class="bg-white p-4 shadow rounded-lg mb-6">
                <form method="GET" action="{{ route("admin.Rahan.search") }}" class="flex items-center">
                    <input 
                        type="text" 
                        name="query" 
                        id="query"
                        value="{{ old('query', $query ?? '') }}" 
                        placeholder="Raadi magaca   darafka koowaad iyo darafka Labaad " 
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
            @if( $Rahans->isNotEmpty())
                <div class="overflow-x-auto bg-white shadow rounded-lg">
                    <table class="min-w-full table-auto border-collapse border border-gray-200">
                    <thead class="py-5 text-white">
                        <tr class="bg-blue-600 text-left text-xs font-semibold uppercase tracking-widest text-white py-10">
                            <x-th>ID</x-th>
                            <x-th>Tix</x-th>

                            <x-th>Darafka Koowaad</x-th>
                           
                            <x-th>Matalaha Darafka Koowaad</x-th>
                            <x-th>Titleka Matalaha Darafka Koowaad</x-th>
                            <x-th>sawirka darafka koowaad</x-th>
                      
                         
                            <x-th>Matalaha Darafka Koowaad</x-th>
                           
                            <x-th>Titleka Matalaha Darafka labaad</x-th>
                            <x-th>Sawirka Darafka labaad</x-th>
                          
                            <x-th>QiimahaMaalgelinta</x-th>
                            <x-th>Magaalada</x-th>
                            <x-th>NoocaHantida</x-th>
                            <x-th>MeeshAyKuYaallaan</x-th>
                            <x-th>Cabbirkeeda</x-th>
                            <x-th>GuriNumber</x-th>
                            <x-th>Mulkiyadda</x-th>
                            <x-th>QiimahaDhismaha</x-th>

                            
                           








                           
                          

                            
                            <x-th>QiimahaNootaayada</x-th>
                            <x-th>Dateka Nootaayada</x-th>
                            <x-th>Created_at</x-th>
                            <x-th>Updated_at</x-th>
                            <x-th>Docs</x-th>
                          





                            </tr>
                        </thead>
                        <tbody class="bg-white">
                        @forelse ($Rahans as $rahan)
                           <tr>
                           <x-td>{{ $rahan->id}}</x-td>
                           <x-td>{{ $rahan->Tix}}</x-td>

                           <x-td>{{  $rahan->darafkaKoowaad }}</x-td>
                           <x-td>{{  $rahan->MatalahaDarafkaKowaad }}</x-td>
                           <x-td>{{  $rahan->TitlekaMatalahaDarafkaKowaad }}</x-td>
                           
                           <x-td>{!! $rahan->sawirkaTitlekaMatalahaDarafkoowaad ? '<img src="' . asset($rahan->sawirkaTitlekaMatalahaDarafkoowaad) . '" alt="First Witness Image" width="100px" height="100px">' : '' !!}</x-td>
                     
                         

                         
                        
                          
                           
              
                       
                     
                          
                            
                           <x-td>{{  $rahan->MatalahaDarafkalabaad}}</x-td>
                          
                          
                       
                          
                           <x-td>{{  $rahan->TitlekaMatalahaDarafkalabaad }}</x-td>
                           <x-td>{!! $rahan->sawirkaTitlekaMatalahaDarafkalabaad ? '<img src="' . asset($rahan->sawirkaTitlekaMatalahaDarafkalabaad) . '" alt="First Witness Image" width="100px" height="100px">' : '' !!}</x-td>
                           <x-td>{{  $rahan->QiimahaMaalgelinta }}</x-td>
                           <x-td>{{  $rahan->address}}</x-td>

                           <x-td>{{  $rahan->NoocaHantida }}</x-td>
                           <x-td>{{  $rahan->MeeshAyKuYaallaan }}</x-td>
                           <x-td>{{  $rahan->Cabbirkeeda}}</x-td>

                           <x-td>{{  $rahan->GuriNumber }}</x-td>
                           <x-td>{{  $rahan->Mulkiyadda }}</x-td>
                           <x-td>{{  $rahan->QiimahaDhismaha}}</x-td>

                         
                          
                           

                   


                           <x-td>{{  $rahan->QiimahaNootaayada }}</x-td>
                           <x-td>{{  $rahan->DateNotaayoRahan }}</x-td>

                           <x-td>{{  $rahan->created_at }}</x-td>
                           <x-td>{{  $rahan->updated_at }}</x-td>
                           <x-td>
    <a href="{{ route("admin.Rahan.search.results" ,['id' => $rahan->id]) }}" target="_blank" class="text-blue-900">
 Docs
    </a>
</x-td>

                          

                           @empty
                    <tr>
                        <td colspan="3" class="text-center">No Rahan found.</td>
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
