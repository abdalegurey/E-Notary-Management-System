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
                
            <h4 class="text-md text-slate-700">Data Entry Of Rahan   management</h4>
            <a href="{{route("admin.Rahan.create")}}" class="text-md text-blue-900 hover:underline">Add new</a>
        </div>
                <div class="overflow-x-auto max-w-full">
                    <table class="min-w-full table-auto border-collapse shadow-lg rounded-lg border">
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
                            <x-th>Edit</x-th>
                            <x-th>Delete</x-th>






                            </tr>
                        </thead>
                        <tbody class="bg-white">
                        @forelse ($rahans as $rahan)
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
    <a href="{{ route("admin.Rahan.Document" ,['id' => $rahan->id]) }}" target="_blank" class="text-blue-900">
 Docs
    </a>
</x-td>

                           <x-td><a href="{{route("admin.Rahan.edit",$rahan->id)}} "  class="text-blue-900 ">Edit</a></x-td>
<x-td>
                       

<form method="POST" action="{{route("admin.Rahan.destroy",$rahan->id)}}">
          @csrf
          @method("DELETE")
            <x-danger-button>Delete</x-danger-button>
            </form>
          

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

             
            </div>
            <div class="p-4">
<p> {{ $rahans->links()}} </p>
        </div>
        </div>
    </div>
</x-app-layout>
