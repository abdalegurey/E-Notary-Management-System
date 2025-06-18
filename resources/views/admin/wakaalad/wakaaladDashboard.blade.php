<x-app-layout>



<h1 class="font-bold">Daily Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $dailyNotayoWakaaladCount}}" desc="Total Daily Wakaalad Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-building" />
<x-dashcard text="{{    $dailyIncomeNotarywakaalad}}" desc=" Daily Income Of Wakaalad" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-building" />
</div>

<h1 class="mt-5 font-bold">Monthly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $monthlyNotayoWakaalad }}" desc="Total Monthly Wakaalad Notary " textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-building" />
<x-dashcard text="{{   $monthlyincomeNotarywakaalad}}" desc="Monthly Income Of Wakaalad" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-building" />
</div>


<h1 class="mt-5 font-bold">Yearly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $yearlyNotayoWakaalad }}" desc=" Total Yearly Wakaalad Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-building" />
<x-dashcard text="{{    $yearlyincomeNotaryWakaalad}}" desc="Yearly Income Of Wakaalad" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-building" />
</div>


</x-app-layout>