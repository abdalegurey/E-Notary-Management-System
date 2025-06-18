<x-app-layout>



<h1 class="font-bold">Daily Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $dailyNotayoSuberloogoCount}}" desc="Total Daily Superloogo Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-star" />
<x-dashcard text="{{    $dailyIncomeNotarysuberloogo}}" desc=" Daily Income Of Superloogo" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-star" />
</div>

<h1 class="mt-5 font-bold">Monthly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $monthlyNotayoSuberloogoCount }}" desc="Total Monthly Superloogo Notary " textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-star" />
<x-dashcard text="{{   $monthlyincomeNotarySuberloogo}}" desc="Monthly Income Of Superloogo" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-star" />
</div>


<h1 class="mt-5 font-bold">Yearly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $yearlyNotayoSuberloogoCount}}" desc=" Total Yearly Superloogo Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-star" />
<x-dashcard text="{{    $yearlyincomeNotarySuberloogo}}" desc="Yearly Income Of Superloogo" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-star" />
</div>


</x-app-layout>