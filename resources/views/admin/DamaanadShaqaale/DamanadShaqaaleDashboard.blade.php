<x-app-layout>



<h1 class="font-bold">Daily Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $dailyNotayoDamaanadCount }}" desc="Total Daily Damaanad Shaqaale Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-user-tie" />
<x-dashcard text="{{    $dailyIncomeNotaryDamaanad}}" desc=" Daily Income Of damaanad Shaqaale" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-user-tie" />
</div>

<h1 class="mt-5 font-bold">Monthly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $monthlyNotayoDamaanadCount}}" desc="Total Monthly Damaanad Shaqaale Notary " textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-user-tie" />
<x-dashcard text="{{   $monthlyincomeNotaryDamaanad}}" desc="Monthly Income Of Damaanad Shaqaale" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-user-tie" />
</div>


<h1 class="mt-5 font-bold">Yearly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $yearlyNotayoDamaanadCount}}" desc=" Total Yearly Damaanad Shaqaale Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-user-tie" />
<x-dashcard text="{{    $yearlyincomeNotaryDamaanad}}" desc="Yearly Income Of Damaanad" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-user-tie" />
</div>


</x-app-layout>