<x-app-layout>
  
        <div class="container max-w-7xl p-6">
            <!-- Search Section -->
            <div class="bg-white p-4 shadow rounded-lg mb-6">
                <form method="GET" action="{{ route("admin.Wakaalads.search") }}" class="flex items-center">
                    <input 
                        type="text" 
                        name="query" 
                        id="query"
                        value="{{ old('query', $query ?? '') }}" 
                        placeholder="Raadi magaca wakiilka iyo magaca wakiishaha" 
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
            @if( $wakaalads->isNotEmpty())
                <div class="overflow-x-auto bg-white shadow rounded-lg">
                    <table class="min-w-full table-auto border-collapse border border-gray-200">
                    <thead class="py-5 text-white">
                        <tr class="bg-blue-600 text-left text-xs font-semibold uppercase tracking-widest text-white py-10">
                            <x-th>ID</x-th>
                            <x-th>MagacaWakiishaga</x-th>
                            <x-th>NumberkaWakiishaha</x-th>
                            <x-th>sawirkaWakiishaha</x-th>
                            <x-th>MagacaWakiilka</x-th>
                            <x-th>NumberkaWakiilka</x-th>
                            <x-th>sawirkaWakiilka</x-th>
                            <x-th>BankName</x-th>
                            <x-th>price</x-th>
                            <x-th>QiimahaNootaayada</x-th>
                            <x-th>DateNotaayoWakaalad</x-th>
                            

                            
                           
                            <x-th>Created_at</x-th>
                            <x-th>Updated_at</x-th>
                            <x-th>Docs</x-th>
                            <x-th>Edit</x-th>
                            <x-th>Delete</x-th>






                            </tr>
                        </thead>
                        <tbody class="bg-white">
                        @forelse ($wakaalads  as $wakaalad)
                           <tr>
                           <x-td>{{ $wakaalad->id}}</x-td>
                           <x-td>{{  $wakaalad->MagacaWakiishaha }}</x-td>
                           <x-td>{{  $wakaalad->NumberkaWakiishaha }}</x-td>

                         

                           <x-td>{!! $wakaalad->sawirkaWakiishaha ? '<img src="' . asset($wakaalad->sawirkaWakiishaha) . '" alt="Buyer Image" width="100px" height="100px">' : '' !!}</x-td>
                        
                          
                           <x-td>{{  $wakaalad->MagacaWakiilka }}</x-td>
                           <x-td>{{  $wakaalad->NumberkaWakiilka }}</x-td>
                           <x-td>{!! $wakaalad->sawirkaWakiilka ? '<img src="' . asset($wakaalad->sawirkaWakiilka) . '" alt="Buyer Image" width="100px" height="100px">' : '' !!}</x-td>
                           <x-td>{{  $wakaalad->BankName}}</x-td>
                          
                            
                         
                         
                           <x-td>{{  $wakaalad->price}}</x-td>
                           <x-td>{{  $wakaalad->QiimahaNootaayada}}</x-td>
                         
                        
                         
                       
                           <x-td>{{  $wakaalad->DateNotaayoWakaalad}}</x-td>

                           <x-td>{{  $wakaalad->created_at }}</x-td>
                           <x-td>{{  $wakaalad->updated_at }}</x-td>
                           <x-td>
 
    <a href="{{route("admin.Wakaalad.search.results",['id' => $wakaalad->id])}}" target="_blank" class="text-blue-900">
        Docs
    </a>
  
</x-td>

                           <x-td><a href="{{route("admin.Wakaalad.edit", $wakaalad->id)}} "  class="text-blue-900 ">Edit</a></x-td>
<x-td>
                       

<form method="POST" action="{{route("admin.Wakaalad.destroy",$wakaalad->id)}}">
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
            @else
                <p class="text-gray-500 text-center mt-4">No results found for Houses.</p>
            @endif
        </div>




</x-app-layout>
