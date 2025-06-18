<x-app-layout>



<h1 class="font-bold">Daily Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{   $dailyNotayoEarthCount}}" desc="Total Daily earth Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-globe" />
<x-dashcard text="{{    $dailyIncomeNotaryEarth}}" desc=" Daily Income Of Earth" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-globe" />
</div>

<h1 class="mt-5 font-bold">Monthly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $monthlyNotayoEarthCount }}" desc="Total Monthly Earth Notary " textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-globe" />
<x-dashcard text="{{   $monthlyincomeNotaryEarth}}" desc="Monthly Income Of Earth" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-globe" />
</div>


<h1 class="mt-5 font-bold">Yearly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $yearlyNotayoEarthCount }}" desc=" Total Yearly Earth Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-globe" />
<x-dashcard text="{{    $yearlyincomeNotaryEarth}}" desc="Yearly Income Of Earth" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-globe" />
</div>


</x-app-layout>