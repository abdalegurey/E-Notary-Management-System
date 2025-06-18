<x-app-layout>
    

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="text-md text-slate-700">
                <h1><x-success /></h1>
                </div>
            <div class="flex justify-between p-2">
                
            <h4 class="text-md text-slate-700">Data Entry Of Wakaalad Management</h4>
            <a href="{{route("admin.Wakaalad.create")}}" class="text-md text-blue-900 hover:underline">Add new</a>
        </div>
                <div class="overflow-x-auto max-w-full">
                    <table class="min-w-full table-auto border-collapse shadow-lg rounded-lg border">
                        <thead class="py-5 text-white">
                        <tr class="bg-blue-600 text-left text-xs font-semibold uppercase tracking-widest text-white py-10">
                            <x-th>ID</x-th>
                            <x-th>Tix</x-th>
                            <x-th>MagacaWakiishaHa</x-th>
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
                           <x-td>{{  $wakaalad->tix}}</x-td>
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
 
    <a href="{{route("admin.Wakaalad.Document",['id' => $wakaalad->id])}}" target="_blank" class="text-blue-900">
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
                        <td colspan="3" class="text-center">No Wakaalad found.</td>
                    </tr>
                @endforelse


                         
                           
                            
                            
                            <!-- More rows can be added here -->
                        </tbody>

                       
                    </table>
                </div>

             
            </div>
            <div class="p-4">
<p> {{ $wakaalads ->links()}} </p>
        </div>
        </div>
    </div>


</x-app-layout>