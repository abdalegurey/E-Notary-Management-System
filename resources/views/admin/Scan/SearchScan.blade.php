<x-app-layout>
  
        <div class="container max-w-7xl p-6">
            <!-- Search Section -->
            <div class="bg-white p-4 shadow rounded-lg mb-6">
                <form method="GET" action="{{ route("admin.scan.search") }}" class="flex items-center">
                    <input 
                        type="text" 
                        name="query" 
                        id="query"
                        value="{{ old('query', $query ?? '') }}" 
                        placeholder="Raadi magaca    " 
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
            @if( $Scans->isNotEmpty())
                <div class="overflow-x-auto bg-white shadow rounded-lg">
                    <table class="min-w-full table-auto border-collapse border border-gray-200">
                    <thead class="py-5 text-white">
                        <tr class="bg-blue-600 text-left text-xs font-semibold uppercase tracking-widest text-white py-10">
                            <x-th>ID</x-th>
                            <x-th>Name</x-th>

                            <x-th>phone</x-th>
                            <x-th>Description</x-th>
                            <x-th>Dateka Nootaayada</x-th>
                            <x-th>File</x-th>
                           
                          








                           
                          

                            
                         
                        
                           
                      
                            <x-th>Created_at</x-th>
                            <x-th>Updated_at</x-th>
                          






                            </tr>
                        </thead>
                        <tbody class="bg-white">
                        @forelse ($Scans as $scan)
                           <tr>
                           <x-td>{{ $scan->id}}</x-td>
                           <x-td>{{ $scan->name}}</x-td>
                           <x-td>{{ $scan->phone}}</x-td>
                            <x-td>{{ $scan->Description}}</x-td>

                         
                           <x-td>{{  $scan->DateNotaayoScan }}</x-td>
                           <x-td>
    @if ($scan->FilePDForDocs)
        <a href="{{ asset($scan->FilePDForDocs) }}" download class="text-green-600 hover:underline">
            Download
        </a>
    @else
        <span class="text-gray-400">No File</span>
    @endif
</x-td>


                           <x-td>{{  $scan->created_at }}</x-td>
                           <x-td>{{  $scan->updated_at }}</x-td>
                      

                          
                           @empty
                    <tr>
                        <td colspan="3" class="text-center">No Scans found.</td>
                    </tr>
                @endforelse


                         
                           
                            
                            
                            <!-- More rows can be added here -->
                        </tbody>

                    </table>
                </div>
            @else
                <p class="text-gray-500 text-center mt-4">No results found for Scan.</p>
            @endif
        </div>




</x-app-layout>
