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
                
            <h4 class="text-md text-slate-700">Data Entry Of Scans   management</h4>
            <a href="{{route("admin.scan.create")}}" class="text-md text-blue-900 hover:underline">Add new</a>
        </div>
                <div class="overflow-x-auto max-w-full">
                    <table class="min-w-full table-auto border-collapse shadow-lg rounded-lg border">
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
                            <x-th>Edit</x-th>
                            <x-th>Delete</x-th>






                            </tr>
                        </thead>
                        <tbody class="bg-white">
                        @forelse ($scans as $scan)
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
                          
                           <x-td><a href="{{route("admin.scan.edit",$scan->id)}} "  class="text-blue-900 ">Edit</a></x-td>
<x-td>
                       

<form method="POST" action="{{route("admin.scan.destroy",$scan->id)}}">
          @csrf
          @method("DELETE")
            <x-danger-button>Delete</x-danger-button>
            </form>
          

          </x-td>
                           @empty
                    <tr>
                        <td colspan="3" class="text-center">No Scans found.</td>
                    </tr>
                @endforelse


                         
                           
                            
                            
                            <!-- More rows can be added here -->
                        </tbody>

                       
                    </table>
                </div>

             
            </div>
            <div class="p-4">
<p> {{ $scans->links()}} </p>
        </div>
        </div>
    </div>
</x-app-layout>
