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
                
            <h4 class="text-md text-slate-700">Data Entry Of Codsi AkoonFurid Management</h4>
            <a href="{{route("admin.CodsiAkoonFurid.create")}}" class="text-md text-blue-900 hover:underline">Add new</a>
        </div>
                <div class="overflow-x-auto max-w-full">
                    <table class="min-w-full table-auto border-collapse shadow-lg rounded-lg border">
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
                            <x-th>Edit</x-th>
                            <x-th>Delete</x-th>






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
    <a href="{{ route("admin.CodsiAkoonFurid.Document", ['id' => $akoon->id]) }}" target="_blank" class="text-blue-900">
        Docs
    </a>
</x-td>

                           <x-td><a href="{{route("admin.CodsiAkoonFurid.edit",$akoon->id)}} "  class="text-blue-900 ">Edit</a></x-td>
<x-td>
                       

<form method="POST" action="{{route("admin.CodsiAkoonFurid.destroy",$akoon->id)}}">
          @csrf
          @method("DELETE")
            <x-danger-button>Delete</x-danger-button>
            </form>
          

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

             
            </div>
            <div class="p-4">
<p> {{ $akoons->links()}} </p>
        </div>
        </div>
    </div>
</x-app-layout>
