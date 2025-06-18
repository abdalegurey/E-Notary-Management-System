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
                
            <h4 class="text-md text-slate-700">Data Entry Of Damiin Management</h4>
            <a href="{{route("admin.Damiinka.create")}}" class="text-md text-blue-900 hover:underline">Add new</a>
        </div>
                <div class="overflow-x-auto max-w-full">
                    <table class="min-w-full table-auto border-collapse shadow-lg rounded-lg border">
                        <thead class="py-5 text-white">
                        <tr class="bg-blue-600 text-left text-xs font-semibold uppercase tracking-widest text-white py-10">
                            <x-th>ID</x-th>
                            <x-th>Tix</x-th>

                            <x-th>Magaca Damiinka</x-th>
                            <x-th>Numberka Damiinka</x-th>
                            <x-th>Nooca Aqoonsiga</x-th>
                            
                            <x-th>Aqoonsiga Damiinka</x-th>
                            <x-th>Dalka damiinka</x-th>
                           
                            <x-th>Magaalada Damiinka</x-th>
                            <x-th>Xaafadda Damiinka</x-th>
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
                            <x-th>Edit</x-th>
                            <x-th>Delete</x-th>






                            </tr>
                        </thead>
                        <tbody class="bg-white">
                        @forelse ($damiins  as $damiin)
                           <tr>
                           <x-td>{{ $damiin->id}}</x-td>
                           <x-td>{{  $damiin->tix }}</x-td>
                           <x-td>{{  $damiin->DamiinName }}</x-td>
                           <x-td>{{  $damiin->DamiinPhone}}</x-td>
                           <x-td>{{  $damiin->NoocaAqoonsiga}}</x-td>
                           <x-td>{{  $damiin->Aqoonsi }}</x-td>
                           <x-td>{{  $damiin->Address}}</x-td>
                           <x-td>{{  $damiin->City }}</x-td>
                           <x-td>{{  $damiin->xaafadda }}</x-td>
           
                         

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
 
    <a href="{{route("admin.Damiin.Document",['id' => $damiin->id])}}" target="_blank" class="text-blue-900">
        Docs
    </a>
  
</x-td>

                           <x-td><a href="{{route("admin.Damiinka.edit", $damiin->id)}} "  class="text-blue-900 ">Edit</a></x-td>
<x-td>
                       

<form method="POST" action="{{route("admin.Damiinka.destroy",$damiin->id)}}">
          @csrf
          @method("DELETE")
            <x-danger-button>Delete</x-danger-button>
            </form>
          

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

             
            </div>
            <div class="p-4">
<p> {{ $damiins ->links()}} </p>
        </div>
        </div>
    </div>


</x-app-layout>