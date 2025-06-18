<x-app-layout>
  
        <div class="container max-w-7xl p-6">
            <!-- Search Section -->
            <div class="bg-white p-4 shadow rounded-lg mb-6">
                <form method="GET" action="{{ route("admin.Damiin.search") }}" class="flex items-center">
                    <input 
                        type="text" 
                        name="query" 
                        id="query"
                        value="{{ old('query', $query ?? '') }}" 
                        placeholder="Raadi magaca damiinka ama macmiilka" 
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
            @if( $damiins->isNotEmpty())
                <div class="overflow-x-auto bg-white shadow rounded-lg">
                    <table class="min-w-full table-auto border-collapse border border-gray-200">
                    <thead class="py-5 text-white">
                    <tr class="bg-blue-600 text-left text-xs font-semibold uppercase tracking-widest text-white py-10">
                            <x-th>ID</x-th>
                            <x-th>Tix</x-th>
                            <x-th>Magaca Damiinka</x-th>
                            <x-th>Numberka Damiinka</x-th>
                            
                            <x-th>Aqoonsiga Damiinka</x-th>
                            <x-th>Dalka damiinka</x-th>
                           
                            <x-th>Magaalada Damiinka</x-th>
                            <x-th>Sawirka Damiinka</x-th>
                            <x-th>Magaca Macmiilka </x-th>
                            <x-th>BankName</x-th>
                            <x-th>Nooca Maalgelinta </x-th>
                            <x-th>shaygaMuraabaxada </x-th>
                            <x-th>price</x-th>
                            <x-th>Qiimagha Maalgelinta</x-th>
                            
                           
                            <x-th>Haftada Bishii</x-th>
                            <x-th>Muddada Maalgelinta lagu bixinayo</x-th>

                            <x-th>QiimahaNootaayada</x-th>
                            <x-th>DateNotaayoWakaalad</x-th>
                            

                            
                           
                            <x-th>Created_at</x-th>
                            <x-th>Updated_at</x-th>
                            <x-th>Docs</x-th>
                           





                            </tr>
                        </thead>
                        <tbody class="bg-white">
                        <tbody class="bg-white">
                        @forelse ($damiins  as $damiin)
                           <tr>
                           <x-td>{{ $damiin->id}}</x-td>
                           <x-td>{{  $damiin->Tix }}</x-td>
                           <x-td>{{  $damiin->DamiinName }}</x-td>
                           <x-td>{{  $damiin->DamiinPhone}}</x-td>
                           <x-td>{{  $damiin->Aqoonsi }}</x-td>
                           <x-td>{{  $damiin->Address}}</x-td>
                           <x-td>{{  $damiin->City }}</x-td>
           
                         

                           <x-td>{!! $damiin->image ? '<img src="' . asset($damiin->image) . '" alt="Buyer Image" width="100px" height="100px">' : '' !!}</x-td>
                        
                          
                           <x-td>{{  $damiin->MacmiilName }}</x-td>
                           <x-td>{{  $damiin->BankName }}</x-td>
                           <x-td>{{  $damiin->NoocaMaalgelinta}}</x-td>
                           <x-td>{{  $damiin->shaygaMuraabaxada}}</x-td>
                          
                           <x-td>{{  $damiin->price}}</x-td>
                          
                            
                         
                         
                           <x-td>{{  $damiin->LacagtiiAfsomali}}</x-td>
               
                           <x-td>{{  $damiin->HaftadaBishii}}</x-td>
                           <x-td>{{  $damiin->MuddadaMaalgelintaLaguBixinayo}}</x-td>
                          
                           <x-td>{{  $damiin->QiimahaNootaayada}}</x-td>
                         
                        
                         
                       
                           <x-td>{{  $damiin->DateNotaayoDamiinka}}</x-td>

                           <x-td>{{  $damiin->created_at }}</x-td>
                           <x-td>{{  $damiin->updated_at }}</x-td>
                           <x-td>
 
    <a href="{{route("admin.Damiin.search.results",['id' => $damiin->id])}}" target="_blank" class="text-blue-900">
        Docs
    </a>
  
</x-td>

                         
                           @empty
                    <tr>
                        <td colspan="3" class="text-center">No Damiin found.</td>
                    </tr>
                @endforelse


                         
                           
                            
                            
                      


                         
                           
                            
                            
                            <!-- More rows can be added here -->
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-center mt-4">No results found for Damaanad.</p>
            @endif
        </div>




</x-app-layout>
