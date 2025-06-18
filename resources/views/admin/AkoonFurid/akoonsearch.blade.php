<x-app-layout>
  
        <div class="container max-w-7xl p-6">
            <!-- Search Section -->
            <div class="bg-white p-4 shadow rounded-lg mb-6">
                <form method="GET" action="{{ route("admin.CodsiAkoonFurid.search") }}" class="flex items-center">
                    <input 
                        type="text" 
                        name="query" 
                        id="query"
                        value="{{ old('query', $query ?? '') }}" 
                        placeholder="Search by Accoun Name..." 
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
            @if($akoons->isNotEmpty())
                <div class="overflow-x-auto bg-white shadow rounded-lg">
                    <table class="min-w-full table-auto border-collapse border border-gray-200">
                    <thead class="py-5 text-white">
                        <tr class="bg-blue-600 text-left text-xs font-semibold uppercase tracking-widest text-white py-10">
                            <x-th>ID</x-th>
                            <x-th>Tix</x-th>
                            <x-th>ShaqsigaLoofurayo</x-th>
                            <x-th>sawirkashaqsigaLoofurayo</x-th>
                            <x-th>BankName</x-th>
                            <x-th>Address</x-th>
                            <x-th>MagacaAkoonkaLaguqorayo</x-th>
                            <x-th>oneRemoveName</x-th>
                            <x-th>oneRemovePhone</x-th>
                            <x-th>oneRemoveImage</x-th>

                            <x-th>twoRemoveName</x-th>



                            
                          
                            <x-th>twoRemovePhone</x-th>
                            <x-th>twoRemoveImage</x-th>
                            <x-th>threeRemoveName</x-th>
                            <x-th>threeRemovePhone</x-th>
                            <x-th>threeRemoveImage</x-th>
                            <x-th>fourRemoveName</x-th>
                            <x-th>fourRemovePhone</x-th>
                            <x-th>fourRemoveImage</x-th>
                            <x-th>fiveRemoveName</x-th>
                            <x-th>fiveRemovePhone</x-th>
                            <x-th>fiveRemoveImage</x-th>
                            <x-th>QiimahaNootaayada</x-th>
                            <x-th>DateNotaayoAkoonFurid</x-th>
                            
                                                         




                            
                            
                            <x-th>Created_at</x-th>
                            <x-th>Updated_at</x-th>
                            <x-th>Docs</x-th>
                            


                            </tr>
                        </thead>
                        <tbody class="bg-white">
                        @forelse ($akoons as $akoon)
                           <tr>
                           <x-td>{{ $akoon->id}}</x-td>
                           <x-td>{{  $akoon->Tix }}</x-td>
                           <x-td>{{  $akoon->ShaqsigaLoofurayo }}</x-td>
                           

                           <x-td>{!! $akoon->sawirkashaqsigaLoofurayo ? '<img src="' . asset($akoon->sawirkashaqsigaLoofurayo) . '" alt="Buyer Image" width="100px" height="100px">' : '' !!}</x-td>
                        
                          
                           <x-td>{{  $akoon->BankName }}</x-td>
                           <x-td>{{  $akoon->Address }}</x-td>
                           <x-td>{{  $akoon->MagacaAkoonkaLaguqorayo }}</x-td>
                          
                           

                          
                           <x-td>{{  $akoon->oneRemoveName }}</x-td>
                           <x-td>{{  $akoon->oneRemovePhone}}</x-td>
                           <x-td>{!! $akoon->oneRemoveImage ? '<img src="' . asset($akoon->oneRemoveImage) . '" alt="one Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                         

                           

                         

                           <x-td>{{  $akoon->twoRemoveName}}</x-td>
                           <x-td>{{  $akoon->twoRemovePhone}}</x-td>
                           <x-td>{!! $akoon->twoRemoveImage ? '<img src="' . asset($akoon->twoRemoveImage) . '" alt="three Witness Image" width="100px" height="100px">' : '' !!}</x-td>
                          

                           <x-td>{{  $akoon->threeRemoveName}}</x-td>
                           <x-td>{{  $akoon->threeRemovePhone }}</x-td>

                           <x-td>{!! $akoon->threeRemoveImage ? '<img src="' . asset($akoon->threeRemoveImage) . '" alt="three Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $akoon->fourRemoveName}}</x-td>
                           <x-td>{{  $akoon->fourRemovePhone }}</x-td>
                           <x-td>{!! $akoon->fourRemoveImage ? '<img src="' . asset($akoon->fourRemoveImage) . '" alt="Third Witness Image" width="100px" height="100px">' : '' !!}</x-td>
                           

                           <x-td>{{  $akoon->fiveRemoveName}}</x-td>
                           <x-td>{{  $akoon->fiveRemovePhone }}</x-td>
                           <x-td>{!! $akoon->fiveRemoveImage ? '<img src="' . asset($akoon->fiveRemoveImage) . '" alt="Third Witness Image" width="100px" height="100px">' : '' !!}</x-td>


                           <x-td>{{  $akoon->QiimahaNootaayada }}</x-td>
                           <x-td>{{  $akoon->DateNotaayoAkoonFurid }}</x-td>

                           <x-td>{{  $akoon->created_at }}</x-td>
                           <x-td>{{  $akoon->updated_at }}</x-td>
                           <x-td>
    <a href="{{ route("admin.CodsiAkoonFurid.search.results", ['id' => $akoon->id]) }}" target="_blank" class="text-blue-900">
        Docs
    </a>
</x-td>

                           @empty
                    <tr>
                        <td colspan="3" class="text-center">No Aqoonsi akoon furid  found.</td>
                    </tr>
                @endforelse


                         
                           
                            
                            
                            <!-- More rows can be added here -->
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-center mt-4">No results found for codsi  akoonfurid.</p>
            @endif
        </div>



        <script>




        </script>

</x-app-layout>
