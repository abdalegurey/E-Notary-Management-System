<x-app-layout>



<h1 class="font-bold">Daily Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{   $dailyNotayoCadaynGaariCount }}" desc="Total Daily Cadayn Gaari  Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fas fa-taxi" />
<x-dashcard text="{{    $dailyIncomeNotaryCadaynGaari}}" desc=" Daily Income Of Cadayn Gaari Notary " textColor="text-blue-800" bg="bg-blue-200" icon="fas fa-taxi" />
</div>

<h1 class="mt-5 font-bold">Monthly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $monthlyNotayoCadaynGaariCount}}" desc="Total Monthly Cadayn Gaari Notary " textColor="text-blue-800" bg="bg-blue-200" icon="fas fa-taxi" />
<x-dashcard text="{{   $monthlyincomeNotaryCadaynGaari}}" desc="Monthly Income Of Cadayn Gaari Notary " textColor="text-blue-800" bg="bg-blue-200" icon="fas fa-taxi" />
</div>


<h1 class="mt-5 font-bold">Yearly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{   $yearlyNotayoCadaynGaariCount }}" desc=" Total Yearly Cadayn Gaari   Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fas fa-taxi" />
<x-dashcard text="{{ $yearlyincomeNotaryCadaynGaari }}" desc="Yearly Income Of Cadayn Gaari  Notary " textColor="text-blue-800" bg="bg-blue-200" icon="fas fa-taxi" />
</div>


</x-app-layout>