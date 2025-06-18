<x-app-layout>



<h1 class="font-bold">Daily Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $dailyNotayoKaarCount}}" desc="Total Daily Kaar Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-phone" />
<x-dashcard text="{{    $dailyIncomeNotarykaar}}" desc=" Daily Income Of Kaar" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-phone" />
</div>

<h1 class="mt-5 font-bold">Monthly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $monthlyNotayoKaarCount }}" desc="Total Monthly Kaar Notary " textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-phone" />
<x-dashcard text="{{   $monthlyincomeNotaryKaar}}" desc="Monthly Income Of Kaar" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-phone" />
</div>


<h1 class="mt-5 font-bold">Yearly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $yearlyNotayoKaarCount}}" desc=" Total Yearly Kaar Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-phone" />
<x-dashcard text="{{    $yearlyincomeNotarykaar}}" desc="Yearly Income Of Kaar" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-phone" />
</div>


</x-app-layout>