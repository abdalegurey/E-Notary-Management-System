<x-app-layout>



<h1 class="font-bold">Daily Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $dailyNotayorahanCount}}" desc="Total Daily Rahan Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-money-bill-wave" />
<x-dashcard text="{{    $dailyIncomeNotaryrahan}}" desc=" Daily Income Of Rahan" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-money-bill-wave" />
</div>

<h1 class="mt-5 font-bold">Monthly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $monthlyNotayorahanCount }}" desc="Total Monthly Rahan Notary " textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-money-bill-wave" />
<x-dashcard text="{{   $monthlyincomeNotaryRahan}}" desc="Monthly Income Of Rahan" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-money-bill-wave" />
</div>


<h1 class="mt-5 font-bold">Yearly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $yearlyNotayoRahanCount}}" desc=" Total Yearly Rahan Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-money-bill-wave" />
<x-dashcard text="{{    $yearlyincomeNotaryRahan}}" desc="Yearly Income Of Rahan" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-money-bill-wave" />
</div>


</x-app-layout>