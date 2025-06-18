<x-app-layout>



<h1 class="font-bold">Daily Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{   $dailyNotayoAkoonfuridCount }}" desc="Total Daily Codsi Akoon furid Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-file-signature" />
<x-dashcard text="{{    $dailyIncomeNotaryAkoonfurid}}" desc=" Daily Income Of Codsi Akoon furid " textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-file-signature" />
</div>

<h1 class="mt-5 font-bold">Monthly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{  $monthlyNotayoAkoonfuridCount }}" desc="Total Monthly Codsi Akoon Furid Notary " textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-file-signature" />
<x-dashcard text="{{   $monthlyincomeNotaryAkoonfurid}}" desc="Monthly Income Of Codsi Akoon furid " textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-file-signature" />
</div>


<h1 class="mt-5 font-bold">Yearly Report</h1>

<div class="grid lg:grid-cols-3 md:grid-cols-2 gap-6 w-full max-w-6xl mt-5">

<x-dashcard text="{{   $yearlyNotayoAkoonfuridCount }}" desc=" Total Yearly Codsi Akoon furid  Notary" textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-file-signature" />
<x-dashcard text="{{ $yearlyincomeNotaryAkoonfurid  }}" desc="Yearly Income Of Codsi Akoon furid " textColor="text-blue-800" bg="bg-blue-200" icon="fa-solid fa-file-signature" />
</div>


</x-app-layout>