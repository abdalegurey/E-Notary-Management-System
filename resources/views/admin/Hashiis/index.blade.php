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
                
            <h4 class="text-md text-slate-700">Data Entry Of  Agreement  nagement</h4>
            <a href="{{route("admin.Hashiis.create")}}" class="text-md text-blue-900 hover:underline">Add new</a>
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
                            <x-th>Darafka labaad</x-th>
                         
                            <x-th>Matalaha Darafka Koowaad</x-th>
                           
                            <x-th>Titleka Matalaha Darafka labaad</x-th>
                            <x-th>Sawirka Darafka labaad</x-th>
                          
                            <x-th>Nooca Hashiiska</x-th>
                            <x-th>Numberka qodobada Hashiiska</x-th>
                            <x-th>Qodobka Koowaad</x-th>
                            <x-th>Qodobka labaad</x-th>
                            <x-th>Qodobka Saddexaad</x-th>
                            <x-th>Qodobka Afaraad</x-th>
                            <x-th>Qodobka Shanaad</x-th>

                            <x-th>Qodobka Lixaad</x-th>
                            <x-th>Qodobka Todobaad</x-th>
                            <x-th>Qodobka siddeedaad</x-th>
                            <x-th>Qodobka Sagaalaad</x-th>
                            <x-th>Qodobka Tobnaad</x-th>

                            <x-th>Qodobka Kow iyo Tobnaad</x-th>
                            <x-th>Qodobka Labo Iyo Tobnaad</x-th>
                            <x-th>Qodobka Saddex Iyo Tobnaad</x-th>
                            <x-th>Qodobka Afar Iyo Tobnaad</x-th>
                            <x-th>Qodobka Shan Iyo Tobnaad</x-th>

                            <x-th>Qodobka lix iyo Tobaand</x-th>
                            <x-th>Qodobka Todobo Iyo Tobnaad</x-th>
                            <x-th>Qodobka siddeedaad Iyo Tobnaad</x-th>
                            <x-th>Qodobka Sagaal Iyo Tobnaad</x-th>
                            <x-th>Qodobka labaatanaad</x-th>

                           








                           
                          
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
                        @forelse ($Hashiisesh as $hashiis)
                           <tr>
                           <x-td>{{ $hashiis->id}}</x-td>
                           <x-td>{{ $hashiis->Tix}}</x-td>

                           <x-td>{{  $hashiis->darafkaKoowaad }}</x-td>
                           <x-td>{{  $hashiis->MatalahaDarafkaKowaad }}</x-td>
                           <x-td>{{  $hashiis->TitlekaMatalahaDarafkaKowaad }}</x-td>
                           <x-td>{!! $hashiis->sawirkaTitlekaMatalahaDarafkoowaad ? '<img src="' . asset($hashiis->sawirkaTitlekaMatalahaDarafkoowaad) . '" alt="First Witness Image" width="100px" height="100px">' : '' !!}</x-td>
                     
                         

                         
                        
                          
                           
                           
                           <x-td>{{  $hashiis->darafkalabaad}}</x-td>
                       
                     
                          
                            
                          
                          
                          
                          
                           <x-td>{{  $hashiis->MatalahaDarafkalabaad}}</x-td>
                           <x-td>{{  $hashiis->TitlekaMatalahaDarafkalabaad }}</x-td>

                           <x-td>{!! $hashiis->sawirkaTitlekaMatalahaDarafkalabaad ? '<img src="' . asset($hashiis->sawirkaTitlekaMatalahaDarafkalabaad) . '" alt="First Witness Image" width="100px" height="100px">' : '' !!}</x-td>
                     
                        
                           <x-td>{{  $hashiis->NoocaHashiiska }}</x-td>
                           <x-td>{{  $hashiis->numberkaQodobadaHashiiska}}</x-td>

                           <x-td>{{  $hashiis->QodobkaKowaad}}</x-td>
                           <x-td>{{  $hashiis->QodobkaLabaad }}</x-td>
                           <x-td>{{  $hashiis->QodobkaSaddexaad }}</x-td>
                           <x-td>{{  $hashiis->QodobkaAfaraad }}</x-td>
                           <x-td>{{  $hashiis->QodobkaShanaad}}</x-td>


                           <x-td>{{  $hashiis->QodobkaLixaad}}</x-td>
                           <x-td>{{  $hashiis->QodobkaTodobaad}}</x-td>
                           <x-td>{{  $hashiis->QodobkaSiddeedaad }}</x-td>
                           <x-td>{{  $hashiis->QodobkaSagaalaad}}</x-td>
                           <x-td>{{  $hashiis->QodobkaTobnaad}}</x-td>

                           <x-td>{{  $hashiis->QodobkaKowIyoTobnaad}}</x-td>
                           <x-td>{{  $hashiis->QodobkaLaboIyoTobnaad}}</x-td>
                           <x-td>{{  $hashiis->QodobkaSaddexIyoTobnaad }}</x-td>
                           <x-td>{{  $hashiis->QodobkaAfarIyoTobnaad}}</x-td>
                           <x-td>{{  $hashiis->QodobkaShanIyoTobnaad}}</x-td>


                           <x-td>{{  $hashiis->QodobkaLixIyoTobnaad}}</x-td>
                           <x-td>{{  $hashiis->QodobkaTodobIyoTobnaad}}</x-td>
                           <x-td>{{  $hashiis->QodobkaSiddeedIyoTobnaad}}</x-td>
                           <x-td>{{  $hashiis->QodobkaSagaaliyoTobnaad}}</x-td>
                           <x-td>{{  $hashiis->QodobkaLabaatanaad}}</x-td>
                          
                           

                          
                           <x-td>{{  $hashiis->oneWitnessName }}</x-td>
                           <x-td>{{  $hashiis->oneWitnessPhone }}</x-td>
                           <x-td>{!! $hashiis->oneWitnessImage ? '<img src="' . asset($hashiis->oneWitnessImage) . '" alt="one Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $hashiis->oneWitnessAddress }}</x-td>
                           <x-td>{{  $hashiis->oneWitnessDocument }}</x-td>

                           <x-td>{{  $hashiis->twoWitnessName }}</x-td>
                           <x-td>{{  $hashiis->twoWitnessPhone }}</x-td>
                           <x-td>{!! $hashiis->twoWitnessImage ? '<img src="' . asset($hashiis->twoWitnessImage) . '" alt="" width="100px" height="100px">' : '' !!}
                           </x-td>
                           <x-td>{{  $hashiis->twoWitnessAddress}}</x-td>
                           <x-td>{{  $hashiis->twoWitnessDocument }}</x-td>

                           <x-td>{{  $hashiis->threeWitnessName}}</x-td>
                           <x-td>{{  $hashiis->threeWitnessPhone }}</x-td>
                           <x-td>{!! $hashiis->threeWitnessImage ? '<img src="' . asset($hashiis->threeWitnessImage) . '" alt="three Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $hashiis->threeWitnessAddress}}</x-td>
                           <x-td>{{  $hashiis->threeWitnessDocument }}</x-td>

                           <x-td>{{  $hashiis->fourWitnessName}}</x-td>
                           <x-td>{{  $hashiis->fourWitnessPhone}}</x-td>
                           <x-td>{!! $hashiis->fourWitnessImage ? '<img src="' . asset($hashiis->fourWitnessImage) . '" alt="Third Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $hashiis->fourWitnessAddress}}</x-td>
                           <x-td>{{  $hashiis->fourWitnessDocument }}</x-td>

                           <x-td>{{  $hashiis->fiveWitnessName}}</x-td>
                           <x-td>{{  $hashiis->fiveWitnessPhone }}</x-td>
                           <x-td>{!! $hashiis->fiveWitnessImage ? '<img src="' . asset($hashiis->fiveWitnessImage) . '" alt="Third Witness Image" width="100px" height="100px">' : '' !!}</x-td>

                           <x-td>{{  $hashiis->fiveWitnessAddress}}</x-td>
                           <x-td>{{  $hashiis->fiveWitnessDocument }}</x-td>


                           <x-td>{{  $hashiis->QiimahaNootaayada }}</x-td>
                           <x-td>{{  $hashiis->DateNotaayoHashiis }}</x-td>

                           <x-td>{{  $hashiis->created_at }}</x-td>
                           <x-td>{{  $hashiis->updated_at }}</x-td>
                           <x-td>
    <a href="" target="_blank" class="text-blue-900">
  <a href="{{ route("admin.Hashiis.Document", ['id' => $hashiis->id]) }}"  target="_blank" >Docs</a>
    </a>
</x-td>

                           <x-td><a href="{{route("admin.Hashiis.edit",$hashiis->id)}} "  class="text-blue-900 ">Edit</a></x-td>
<x-td>
                       

<form method="POST" action="{{route("admin.Hashiis.destroy",$hashiis->id)}}">
          @csrf
          @method("DELETE")
            <x-danger-button>Delete</x-danger-button>
            </form>
          

          </x-td>
                           @empty
                    <tr>
                        <td colspan="3" class="text-center">No Hashiis found.</td>
                    </tr>
                @endforelse


                         
                           
                            
                            
                            <!-- More rows can be added here -->
                        </tbody>

                       
                    </table>
                </div>

             
            </div>
            <div class="p-4">
<p> {{ $Hashiisesh->links()}} </p>
        </div>
        </div>
    </div>
</x-app-layout>
