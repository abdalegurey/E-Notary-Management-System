<x-app-layout>



<h1 class="font-bold">Daily Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $dailyNotayoHouseCount}}" desc="Total Daily House Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-house" />
<x-dashcard text="{{    $dailyIncomeNotaryHouse}}" desc=" Daily Income Of House" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-house" />
</div>

<h1 class="mt-5 font-bold">Monthly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $monthlyNotayoHouseCount }}" desc="Total Monthly House Notary " textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-house" />
<x-dashcard text="{{   $monthlyincomeNotaryHouse}}" desc="Monthly Income Of House" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-house" />
</div>


<h1 class="mt-5 font-bold">Yearly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $yearlyNotayoHouseCount }}" desc=" Total Yearly House Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-house" />
<x-dashcard text="{{    $yearlyincomeNotaryHouse}}" desc="Yearly Income Of House" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-house" />
</div>


</x-app-layout>