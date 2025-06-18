<x-app-layout>



<h1 class="font-bold">Daily Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{   $dailyNotayoCadaynDhulCount }}" desc="Total Daily CadaynDhul ama Guri  Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fas fa-check-circle" />
<x-dashcard text="{{    $dailyIncomeNotaryCadaynDhul}}" desc=" Daily Income Of CadaynDhul ama Guri Notary " textColor="text-blue-800" bg="bg-blue-200" icon="fas fa-check-circle" />
</div>

<h1 class="mt-5 font-bold">Monthly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $monthlyNotayoCadaynDhulCount}}" desc="Total Monthly CadaynDhul ama Guri Notary " textColor="text-blue-800" bg="bg-blue-200" icon="fas fa-check-circle" />
<x-dashcard text="{{   $monthlyincomeNotaryCadaynDhul}}" desc="Monthly Income Of CadaynDhul ama Guri Notary " textColor="text-blue-800" bg="bg-blue-200" icon="fas fa-check-circle" />
</div>


<h1 class="mt-5 font-bold">Yearly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{   $yearlyNotayoCadaynDhulCount }}" desc=" Total Yearly CadaynDhul ama Guri   Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fas fa-check-circle" />
<x-dashcard text="{{ $yearlyincomeNotaryCadaynDhul }}" desc="Yearly Income Of CadaynDhul ama Guri Notary " textColor="text-blue-800" bg="bg-blue-200" icon="fas fa-check-circle" />
</div>


</x-app-layout>