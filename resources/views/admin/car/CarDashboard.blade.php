<x-app-layout>



<h1 class="font-bold">Daily Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{   $dailyNotayoCarCount }}" desc="Total Daily Car Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa fa-car" />
<x-dashcard text="{{    $dailyIncomeNotaryCar}}" desc=" Daily Income Of Car" textColor="text-blue-800" bg="bg-blue-200" icon="fa fa-car" />
</div>

<h1 class="mt-5 font-bold">Monthly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $monthlyNotayoCarCount }}" desc="Total Monthly Car Notary " textColor="text-blue-800" bg="bg-blue-200" icon="fa fa-car" />
<x-dashcard text="{{   $monthlyincomeNotaryCar}}" desc="Monthly Income Of Car" textColor="text-blue-800" bg="bg-blue-200" icon="fa fa-car" />
</div>


<h1 class="mt-5 font-bold">Yearly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $yearlyNotayoCarCount }}" desc=" Total Yearly Car Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa fa-car" />
<x-dashcard text="{{    $yearlyincomeNotaryCar}}" desc="Yearly Income Of Car" textColor="text-blue-800" bg="bg-blue-200" icon="fa fa-car" />
</div>


</x-app-layout>