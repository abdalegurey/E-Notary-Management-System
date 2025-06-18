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
                
            <h4 class="text-md text-slate-700">Data Entry Of Suberloogo   management</h4>
            <a href="{{route("admin.Suberlogo.create")}}" class="text-md text-blue-900 hover:underline">Add new</a>
        </div>
                <div class="overflow-x-auto max-w-full">
                    <table class="min-w-full table-auto border-collapse shadow-lg rounded-lg border">
                        <thead class="py-5 text-white">
                        <tr class="bg-blue-600 text-left text-xs font-semibold uppercase tracking-widest text-white py-10">
                            <x-th>ID</x-th>
                            <x-th>Tix</x-th>

                            <x-th>shaqsiga iska leh Dhulka/Guriga</x-th>
                           
                            <x-th>jinsiyad</x-th>
                            <x-th>magalaada</x-th>
                            <x-th>ownerMotherName</x-th>
                            <x-th>phone</x-th>
                         
                            <x-th>image</x-th>
                           
                            <x-th>Bari</x-th>
                            <x-th>Waqooyi</x-th>
                          
                            <x-th>koonfur</x-th>
                            <x-th>Galbeed</x-th>
                            <x-th>xaafadda</x-th>
                            <x-th>Zone</x-th>





                            <x-th>Type</x-th>
                            <x-th>qolalka</x-th>
                            <x-th>suuliyaasha</x-th>
                            <x-th>jikooyinka</x-th>
                            <x-th>Deyr</x-th>




                            <x-th>Sohdinta Berri</x-th>
                            <x-th>sohdinta Waqooyi</x-th>
                            <x-th>Sohdinta Galbeed</x-th>

                            <x-th>Sohdinta koonfur</x-th>
                           
                           








                           
                          
                            <x-th>FirstWitnessName</x-th>
                            <x-th>FirstWitnessPhone</x-th>
                            <x-th>firtsWitnessImage</x-th>
                            <x-th>FirstWitnessAddress</x-th>
                            <x-th>firtsWitnessDocument</x-th>
                            <x-th>SecondWitnessName</x-th>
                            <x-th>SecondWitnessPhone</x-th>
                            <x-th>secondWitnessImage</x-th>
                            <x-th>SecondWitnessAddress</x-th>
                            <x-th>secondWitnessDocument</x-th>
                            <x-th>ThirdWitnessName</x-th>
                            <x-th>ThirdWitnessPhone</x-th>
                            <x-th>thirdWitnessImage</x-th>
                            <x-th>ThirdWitnessAddress</x-th>
                            <x-th>thirdWitnessDocument</x-th>

                                                        <x-th>FourthWitnessName</x-th>
                                                         <x-th>FourthWitnessPhone</x-th>
                                                         <x-th>FourthWitnessImage</x-th>
                                                         <x-th>FourthWitnessAddress</x-th>
                                                         <x-th>FourthWitnessDocument</x-th>
                                                         <x-th>FifthWitnessName</x-th>
                                                         <x-th>FifthWitnessPhone</x-th>
                                                         <x-th>FifthWitnessImage</x-th>
                                                         <x-th>FifthWitnessAddress</x-th>
                                                         <x-th>FifthWitnessDocument</x-th>

                            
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
                        @forelse ($subers as $suber)
                           <tr>
                           <x-td>{{ $suber->id}}</x-td>
                           <x-td>{{ $suber->Tix}}</x-td>

                           <x-td>{{  $suber->ownerName }}</x-td>
                           <x-td>{{  $suber->jinsiyad }}</x-td>
                           <x-td>{{  $suber->magalaada }}</x-td>
                           <x-td>{{  $suber->ownerMotherName }}</x-td>
                           <x-td>{{  $suber->phone }}</x-td>
                           <x-td>{!! $suber->ownerimage ? '<img src="' . asset($suber->ownerimage) . '" alt="First Witness Image" width="200px" height="200px">' : '' !!}</x-td>
                     
                         

                         
                        
                          
                           <x-td>{{  $suber->Bari }}</x-td>
                           
                           <x-td>{{  $suber->Waqooyi}}</x-td>
                       
                     
                          
                            
                          
                          
                          
                          
                           <x-td>{{  $suber->koonfur}}</x-td>
                           <x-td>{{  $suber->Galbeed}}</x-td>
                         
                           <x-td>{{  $suber->xaafadda }}</x-td>
                           <x-td>{{  $suber->Zone}}</x-td>

                           <x-td>{{  $suber->Type }}</x-td>
                           <x-td>{{  $suber->qolalka }}qolal</x-td>
                           <x-td>{{  $suber->suuliyaasha }}suuli</x-td>
                           <x-td>{{  $suber->jikooyinka }}jiko</x-td>
                           <x-td>{{  $suber->Deyr ==='Yes' ? "Deyr ayuu leeyahay Gurigaan" : "Deyr malahan Gurigaan" }}</x-td>

                           <x-td>{{  $suber->east}}</x-td>
                           <x-td>{{  $suber->north}}</x-td>
                         
                           <x-td>{{  $suber->west }}</x-td>
                           <x-td>{{  $suber->south}}</x-td>

                          


                          
                          
                           

                          
                           <x-td>{{  $suber->oneWitnessName }}</x-td>
                           <x-td>{{  $suber->oneWitnessPhone }}</x-td>
                           <x-td>{!! $suber->oneWitnessImage ? '<img src="' . asset($suber->oneWitnessImage) . '" alt="one Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $suber->oneWitnessAddress }}</x-td>
                           <x-td>{{  $suber->oneWitnessDocument }}</x-td>

                           <x-td>{{  $suber->twoWitnessName }}</x-td>
                           <x-td>{{  $suber->twoWitnessPhone }}</x-td>
                           <x-td>{!! $suber->twoWitnessImage ? '<img src="' . asset($suber->twoWitnessImage) . '" alt="" width="100px" height="100px">' : '' !!}
                           </x-td>
                           <x-td>{{  $suber->twoWitnessAddress}}</x-td>
                           <x-td>{{  $suber->twoWitnessDocument }}</x-td>

                           <x-td>{{  $suber->threeWitnessName}}</x-td>
                           <x-td>{{  $suber->threeWitnessPhone }}</x-td>
                           <x-td>{!! $suber->threeWitnessImage ? '<img src="' . asset($suber->threeWitnessImage) . '" alt="three Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $suber->threeWitnessAddress}}</x-td>
                           <x-td>{{  $suber->threeWitnessDocument }}</x-td>

                           <x-td>{{  $suber->fourWitnessName}}</x-td>
                           <x-td>{{  $suber->fourWitnessPhone}}</x-td>
                           <x-td>{!! $suber->fourWitnessImage ? '<img src="' . asset($suber->fourWitnessImage) . '" alt="Third Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $suber->fourWitnessAddress}}</x-td>
                           <x-td>{{  $suber->fourWitnessDocument }}</x-td>

                           <x-td>{{  $suber->fiveWitnessName}}</x-td>
                           <x-td>{{  $suber->fiveWitnessPhone }}</x-td>
                           <x-td>{!! $suber->fiveWitnessImage ? '<img src="' . asset($suber->fiveWitnessImage) . '" alt="Third Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $suber->fiveWitnessAddress}}</x-td>
                           <x-td>{{  $suber->fiveWitnessDocument }}</x-td>


                           <x-td>{{  $suber->QiimahaNootaayada }}</x-td>
                           <x-td>{{  $suber->DateNotaayoSuberloogo}}</x-td>

                           <x-td>{{  $suber->created_at }}</x-td>
                           <x-td>{{  $suber->updated_at }}</x-td>
                           <x-td>
    <a href="" target="_blank" class="text-blue-900">
  <a href="{{ route("admin.Suberlogo.Document", ['id' => $suber->id]) }}"  target="_blank" >Docs</a>
    </a>
</x-td>

                           <x-td><a href="{{route("admin.Suberlogo.edit",$suber->id)}} "  class="text-blue-900 ">Edit</a></x-td>
<x-td>
                       

<form method="POST" action="{{route("admin.Suberlogo.destroy",$suber->id)}}">
          @csrf
          @method("DELETE")
            <x-danger-button>Delete</x-danger-button>
            </form>
          

          </x-td>
                           @empty
                    <tr>
                        <td colspan="3" class="text-center">No suberloogo found.</td>
                    </tr>
                @endforelse


                         
                           
                            
                            
                            <!-- More rows can be added here -->
                        </tbody>

                       
                    </table>
                </div>

             
            </div>
            <div class="p-4">
<p> {{ $subers->links()}} </p>
        </div>
        </div>
    </div>
</x-app-layout>
