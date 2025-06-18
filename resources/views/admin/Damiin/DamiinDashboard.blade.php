<x-app-layout>



<h1 class="font-bold">Daily Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $dailyNotayodamiinCount}}" desc="Total Daily Damaanadda Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-shield" />
<x-dashcard text="{{    $dailyIncomeNotarydamiin}}" desc=" Daily Income Of Damaanadda" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-shield" />
</div>

<h1 class="mt-5 font-bold">Monthly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $monthlyNotayoDamiin }}" desc="Total Monthly Damaanadda Notary " textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-shield" />
<x-dashcard text="{{   $monthlyincomeNotaryDamiin}}" desc="Monthly Income Of damaanadda" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-shield" />
</div>


<h1 class="mt-5 font-bold">Yearly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $yearlyNotayoDamiin }}" desc=" Total Yearly Damaanadda Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-shield" />
<x-dashcard text="{{    $yearlyincomeNotaryDamiin}}" desc="Yearly Income Of Damaanadda" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-shield" />
</div>


</x-app-layout>