<x-app-layout>



<h1 class="font-bold">Daily Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $dailyNotayoHashiisCount}}" desc="Total Daily Hashiis Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-pencil-alt" />
<x-dashcard text="{{    $dailyIncomeNotaryHashiis}}" desc=" Daily Income Of Hashiis" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-pencil-alt" />
</div>

<h1 class="mt-5 font-bold">Monthly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $monthlyNotayoHashiisCount}}" desc="Total Monthly Hashiis Notary " textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-pencil-alt" />
<x-dashcard text="{{   $monthlyincomeNotaryHashiis}}" desc="Monthly Income Of Hashiis" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-pencil-alt" />
</div>


<h1 class="mt-5 font-bold">Yearly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $yearlyNotayoHashiisCount}}" desc=" Total Yearly Hashiis Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-pencil-alt" />
<x-dashcard text="{{    $yearlyincomeNotaryHashiis}}" desc="Yearly Income Of Hashiis" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-pencil-alt" />
</div>


</x-app-layout>