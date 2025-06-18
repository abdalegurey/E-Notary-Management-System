<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{asset('assets/css/fontawesome.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}" /> 
    <script src="{{asset('assets/js/script.js')}}"></script>
    <script src="{{asset('assets/js/all.min.js')}}"></script> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Genate Document House</title>
    <style>
            /* ! tailwindcss v3.2.4 | MIT License | https://tailwindcss.com */*,::after,::before{box-sizing:border-box;border-width:0;border-style:solid;border-color:#e5e7eb}::after,::before{--tw-content:''}html{line-height:1.5;-webkit-text-size-adjust:100%;-moz-tab-size:4;tab-size:4;font-family:Figtree, sans-serif;font-feature-settings:normal}body{margin:0;line-height:inherit}hr{height:0;color:inherit;border-top-width:1px}abbr:where([title]){-webkit-text-decoration:underline dotted;text-decoration:underline dotted}h1,h2,h3,h4,h5,h6{font-size:inherit;font-weight:inherit}a{color:inherit;text-decoration:inherit}b,strong{font-weight:bolder}code,kbd,pre,samp{font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;font-size:1em}small{font-size:80%}sub,sup{font-size:75%;line-height:0;position:relative;vertical-align:baseline}sub{bottom:-.25em}sup{top:-.5em}table{text-indent:0;border-color:inherit;border-collapse:collapse}button,input,optgroup,select,textarea{font-family:inherit;font-size:100%;font-weight:inherit;line-height:inherit;color:inherit;margin:0;padding:0}button,select{text-transform:none}[type=button],[type=reset],[type=submit],button{-webkit-appearance:button;background-color:transparent;background-image:none}:-moz-focusring{outline:auto}:-moz-ui-invalid{box-shadow:none}progress{vertical-align:baseline}::-webkit-inner-spin-button,::-webkit-outer-spin-button{height:auto}[type=search]{-webkit-appearance:textfield;outline-offset:-2px}::-webkit-search-decoration{-webkit-appearance:none}::-webkit-file-upload-button{-webkit-appearance:button;font:inherit}summary{display:list-item}blockquote,dd,dl,figure,h1,h2,h3,h4,h5,h6,hr,p,pre{margin:0}fieldset{margin:0;padding:0}legend{padding:0}menu,ol,ul{list-style:none;margin:0;padding:0}textarea{resize:vertical}input::placeholder,textarea::placeholder{opacity:1;color:#9ca3af}[role=button],button{cursor:pointer}:disabled{cursor:default}audio,canvas,embed,iframe,img,object,svg,video{display:block;vertical-align:middle}img,video{max-width:100%;height:auto}[hidden]{display:none}*, ::before, ::after{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: }::-webkit-backdrop{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: }::backdrop{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: }.relative{position:relative}.mx-auto{margin-left:auto;margin-right:auto}.mx-6{margin-left:1.5rem;margin-right:1.5rem}.ml-4{margin-left:1rem}.mt-16{margin-top:4rem}.mt-6{margin-top:1.5rem}.mt-4{margin-top:1rem}.-mt-px{margin-top:-1px}.mr-1{margin-right:0.25rem}.flex{display:flex}.inline-flex{display:inline-flex}.grid{display:grid}.h-16{height:4rem}.h-7{height:1.75rem}.h-6{height:1.5rem}.h-5{height:1.25rem}.min-h-screen{min-height:100vh}.w-auto{width:auto}.w-16{width:4rem}.w-7{width:1.75rem}.w-6{width:1.5rem}.w-5{width:1.25rem}.max-w-7xl{max-width:80rem}.shrink-0{flex-shrink:0}.scale-100{--tw-scale-x:1;--tw-scale-y:1;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.grid-cols-1{grid-template-columns:repeat(1, minmax(0, 1fr))}.items-center{align-items:center}.justify-center{justify-content:center}.gap-6{gap:1.5rem}.gap-4{gap:1rem}.self-center{align-self:center}.rounded-lg{border-radius:0.5rem}.rounded-full{border-radius:9999px}.bg-gray-100{--tw-bg-opacity:1;background-color:rgb(243 244 246 / var(--tw-bg-opacity))}.bg-white{--tw-bg-opacity:1;background-color:rgb(255 255 255 / var(--tw-bg-opacity))}.bg-red-50{--tw-bg-opacity:1;background-color:rgb(254 242 242 / var(--tw-bg-opacity))}.bg-dots-darker{background-image:url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z' fill='rgba(0,0,0,0.07)'/%3E%3C/svg%3E")}.from-gray-700\/50{--tw-gradient-from:rgb(55 65 81 / 0.5);--tw-gradient-to:rgb(55 65 81 / 0);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.via-transparent{--tw-gradient-to:rgb(0 0 0 / 0);--tw-gradient-stops:var(--tw-gradient-from), transparent, var(--tw-gradient-to)}.bg-center{background-position:center}.stroke-red-500{stroke:#ef4444}.stroke-gray-400{stroke:#9ca3af}.p-6{padding:1.5rem}.px-6{padding-left:1.5rem;padding-right:1.5rem}.text-center{text-align:center}.text-right{text-align:right}.text-xl{font-size:1.25rem;line-height:1.75rem}.text-sm{font-size:0.875rem;line-height:1.25rem}.font-semibold{font-weight:600}.leading-relaxed{line-height:1.625}.text-gray-600{--tw-text-opacity:1;color:rgb(75 85 99 / var(--tw-text-opacity))}.text-gray-900{--tw-text-opacity:1;color:rgb(17 24 39 / var(--tw-text-opacity))}.text-gray-500{--tw-text-opacity:1;color:rgb(107 114 128 / var(--tw-text-opacity))}.underline{-webkit-text-decoration-line:underline;text-decoration-line:underline}.antialiased{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}.shadow-2xl{--tw-shadow:0 25px 50px -12px rgb(0 0 0 / 0.25);--tw-shadow-colored:0 25px 50px -12px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.shadow-gray-500\/20{--tw-shadow-color:rgb(107 114 128 / 0.2);--tw-shadow:var(--tw-shadow-colored)}.transition-all{transition-property:all;transition-timing-function:cubic-bezier(0.4, 0, 0.2, 1);transition-duration:150ms}.selection\:bg-red-500 *::selection{--tw-bg-opacity:1;background-color:rgb(239 68 68 / var(--tw-bg-opacity))}.selection\:text-white *::selection{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.selection\:bg-red-500::selection{--tw-bg-opacity:1;background-color:rgb(239 68 68 / var(--tw-bg-opacity))}.selection\:text-white::selection{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.hover\:text-gray-900:hover{--tw-text-opacity:1;color:rgb(17 24 39 / var(--tw-text-opacity))}.hover\:text-gray-700:hover{--tw-text-opacity:1;color:rgb(55 65 81 / var(--tw-text-opacity))}.focus\:rounded-sm:focus{border-radius:0.125rem}.focus\:outline:focus{outline-style:solid}.focus\:outline-2:focus{outline-width:2px}.focus\:outline-red-500:focus{outline-color:#ef4444}.group:hover .group-hover\:stroke-gray-600{stroke:#4b5563}.z-10{z-index: 10}@media (prefers-reduced-motion: no-preference){.motion-safe\:hover\:scale-\[1\.01\]:hover{--tw-scale-x:1.01;--tw-scale-y:1.01;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}}@media (prefers-color-scheme: dark){.dark\:bg-gray-900{--tw-bg-opacity:1;background-color:rgb(17 24 39 / var(--tw-bg-opacity))}.dark\:bg-gray-800\/50{background-color:rgb(31 41 55 / 0.5)}.dark\:bg-red-800\/20{background-color:rgb(153 27 27 / 0.2)}.dark\:bg-dots-lighter{background-image:url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z' fill='rgba(255,255,255,0.07)'/%3E%3C/svg%3E")}.dark\:bg-gradient-to-bl{background-image:linear-gradient(to bottom left, var(--tw-gradient-stops))}.dark\:stroke-gray-600{stroke:#4b5563}.dark\:text-gray-400{--tw-text-opacity:1;color:rgb(156 163 175 / var(--tw-text-opacity))}.dark\:text-white{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.dark\:shadow-none{--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.dark\:ring-1{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(1px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)}.dark\:ring-inset{--tw-ring-inset:inset}.dark\:ring-white\/5{--tw-ring-color:rgb(255 255 255 / 0.05)}.dark\:hover\:text-white:hover{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.group:hover .dark\:group-hover\:stroke-gray-400{stroke:#9ca3af}}@media (min-width: 640px){.sm\:fixed{position:fixed}.sm\:top-0{top:0px}.sm\:right-0{right:0px}.sm\:ml-0{margin-left:0px}.sm\:flex{display:flex}.sm\:items-center{align-items:center}.sm\:justify-center{justify-content:center}.sm\:justify-between{justify-content:space-between}.sm\:text-left{text-align:left}.sm\:text-right{text-align:right}}@media (min-width: 768px){.md\:grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}}@media (min-width: 1024px){.lg\:gap-8{gap:2rem}.lg\:p-8{padding:2rem}}
        </style>
        
   
</head>
<body>

<header style="margin-top:-5px">
<img src="data:image/jpeg;base64,{{ base64_encode(file_get_contents(public_path('assets/images/notayo.jpeg'))) }}" width="70px" height="300px" alt="Logo" style="height:100px; width:100%">
</header>

<hr class="border-gray-400 my-2">

<!-- Date and Reference Number Section -->
<div class="flex justify-between">
    <div class="text-left">
        <h1 class="font-semibold">Date:{{ $house->DateNotaayoHouses}}</h1>
    </div>

    <div class="text-right" style="margin-top:-22px">
        <h1 class="font-semibold">Ref#: MNP000{{ $house->Tix}}/{{ \Carbon\Carbon::parse( $house->DateNotaayoHouses)->format('Y') }}
        </h1>
    </div>
</div>

<div class="text-center mb-4">
    <h2 class="text-2xl font-semibold uppercase underline underline-offset-1" style="">UJEEDO:<span style="text-decoration: underline;" class="underline">KALA WAREEJIN GURI KA DHISAN DHUL CABBIRKIISU YAHAY  {{ rtrim(rtrim($house->width, '0'), '.') }}m X 
{{ rtrim(rtrim($house->length, '0'), '.') }}m </span>


 
 </h2>
</div>

<p>
Anigoo ah   <span class="font-semibold">{{ $house->SellerName }}</span> , miyir qaba, xiskeyguna dhan yahay, raali ah, cid ikhasbaysana aysan jirin, waxaan caddeynayaa in aan kuwareejiyay <span class="font-semibold">{{ $house->BuyerName }}</span> iyo Caruurteeda  Guri dhisan cabirkiisuna dhan yahay <span class="font-semibold">{{ rtrim(rtrim($house->length, '0'), '.') }}</span>m X <span class="font-semibold">{{ rtrim(rtrim($house->width, '0'), '.') }}</span>m = <span class="font-semibold">{{ rtrim(rtrim($house->Area, '0'), '.') }}</span>m2, kana kooban  <span class="font-semibold">{{ $house->qolalka }}Qol</span>, <span class="font-semibold">{{ $house->jikooyinka ==="1" ? "" :$house->jikooyinka }}Jiko</span>, <span class="font-semibold">{{ $house->suuliyaasha }}Suuli</span>,{{  $house->Deyr ==='Yes' ? "Deyr" : "" }}, Gurigaas oo aan anigu mulkiyadiisa leeyahay, kana madax banaan dayn, rahan iyo sheegasho cid kale, wuxuuna ku yaalaa xaafada <span class="font-semibold">{{ $house->AdressGuriga }}</span>, @if(!empty($house->laanta))
    Laanta: <span class="font-semibold">{{ $house->laanta }}</span>
@endif 
 @if(!empty($house->Description))
  <span class="font-semibold">{{ $house->Description}}</span>
@endif 

 @if(!empty($house->Degmada))
   Ee Degmada: <span class="font-semibold">{{ $house->Degmada }}</span>

@endif 


</p>

<p>
Sidaas darteed Laga bilaabo maanta oo taariikhdu tahay <span class="font-semibold">{{ $house->DateNotaayoHouses }}</span>,waxay mulkiyadda Dhulkaas kawareegtay  <span class="font-semibold">{{ $house->SellerName }}</span> , waxayna Mulkiyada dhulkaas si dhamaystiran  ugu wareegtey  lawareegaha dhulka oo ah <span class="font-semibold">{{ $house->BuyerName }}</span>
</p>


<div style="background-color: white; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); border-radius: 0.5rem; border: 1px solid #d1d5db;margin-top:10px">
    <h2 style="font-size: 1rem; font-weight: 600; color: black; padding: 0.1rem;">Sohdimaha Guriga
        
   
    
    Waa sidaan Hoose</h2>
    <table style="width: 100%; background-color: white;">
        <thead style="background-color: #f9fafb;">
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <th style="padding: 0.2rem; text-align: left; font-weight: 500; color: #374151;">Waqooyi</th>
                <th style="padding: 0.2rem; text-align: left; font-weight: 500; color: #374151;">Galbeed</th>
                <th style="padding: 0.2rem; text-align: left; font-weight: 500; color: #374151;">Koonfur</th>
                <th style="padding: 0.2rem; text-align: left; font-weight: 500; color: #374151;">Berri</th>
            </tr>
        </thead>
        <tbody>
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 0.2rem; color: #111827;font-weight:bold">{{  $house->north}}</td>
                <td style="padding: 0.2rem; color: #111827;font-weight:bold">{{  $house->west }}</td>
                <td style="padding: 0.2rem; color: #111827;font-weight:bold">
                {{  $house->south}}
                 
              

                </td>
                <td style="padding: 0.2rem; color: #111827;font-weight:bold;">{{  $house->east}}</td>
            </tr>

            </tbody>
            </table>
       

            </div>

           <div style="background-color: white; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); border-radius: 0.5rem; border: 1px solid #d1d5db; margin-top: 10px;">
  <h2 style="font-size: 1rem; font-weight: 600; color: black; padding: 0.5rem;">Wareejinta Macluumaadka</h2>
  <table style="width: 100%; background-color: white; border-collapse: collapse;">
    <thead style="background-color: #f9fafb;">
      <tr style="border-bottom: 1px solid #e5e7eb;">
     
        <th style="width: 20%; padding: 0.2rem; text-align: left; font-weight: 600; color: #374151;">Qeyb</th>
        <th style="padding: 0.2rem; text-align: left; font-weight: 600; color: #374151;">Magaca</th>
        <th style="padding: 0.2rem; text-align: left; font-weight: 600; color: #374151;">Taleefanka</th>
        <th style="width: 90px; padding: 0.4rem; text-align: left; font-weight: 600; color: #374151;">Sawir</th>
      </tr>
    </thead>
    <tbody>
      <!-- Wareejiyaha Dhulka -->
      <tr style="border-bottom: 1px solid #e5e7eb;">
       
        <td style="padding: 0.2rem; font-weight: 500; color: #111827;">Wareejiyaha Dhulka</td>
        <td style="padding: 0.2rem;"><strong>{{ $house->SellerName }}</strong></td>
        <td style="padding: 0.2rem;"><strong>{{ $house->PhoneSeller }}</strong></td>
        <td style="padding: 0.2rem;">
          <img src="{{ $house->ImageSeller }}" alt="Wareejiye" style="height:50px; width:70px; border-radius: 0.25rem;" loading="lazy">
        </td>
      </tr>

      <!-- Lawareegaha Dhulka -->
      <tr style="border-bottom: 1px solid #e5e7eb;">
       
        <td style="padding: 0.2rem; font-weight: 500; color: #111827;">Lawareegaha Dhulka</td>
        <td style="padding: 0.2rem;"><strong>{{ $house->BuyerName }}</strong></td>
        <td style="padding: 0.2rem;"><strong>{{ $house->PhoneBuyer }}</strong></td>
        <td style="padding: 0.2rem;">
          <img src="{{ $house->ImageSeller }}" alt="Lawareeje" style="height:50px; width:70px; border-radius: 0.25rem;" loading="lazy">
        </td>
      </tr>
    </tbody>
  </table>
</div>


<div style="background-color: white; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); border-radius: 0.5rem; border: 1px solid #d1d5db;margin-top:5px">
    <h2 style="font-size: 1rem; font-weight: 600; color: black; padding: 0.1rem;">Magacyada iyo Saxiixyada Markhaatiyaasha </h2>
    <table style="width: 100%; background-color: white;">
        <thead style="background-color: #f9fafb;">
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <th style="padding: 0.2rem; text-align: left; font-weight: 500; color: #374151;">Magaca</th>
                <th style="padding: 0.2rem; text-align: left; font-weight: 500; color: #374151;">Taleefanka</th>
                <th style="padding: 0.2rem; text-align: left; font-weight: 500; color: #374151;">Sawir</th>
                <th style="padding: 0.2rem; text-align: left; font-weight: 500; color: #374151;">Signature</th>
            </tr>
        </thead>
        <tbody>
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 0.2rem; color: #111827;font-weight:bold">{{ $house->oneWitnessName}}</td>
                <td style="padding: 0.2rem; color: #111827;font-weight:bold">{{ $house->oneWitnessPhone }}</td>
                <td style="padding: 0.2rem;">
                 
                <img src="{{$house->oneWitnessImage}}" width="70px" height="50px" alt="Logo" style="height:50px; width:70px" loading="lazy">

                </td>
                <td style="padding: 0.2rem;">____________</td>
            </tr>
            @if(!empty($house->twoWitnessName) || !empty($house->twoWitnessPhone) || !empty($house->twoWitnessImage))
<tr style="border-bottom: 1px solid #e5e7eb;">
    <td style="padding: 0.2rem; color: #111827;font-weight:bold">{{ $house->twoWitnessName}}</td>
    <td style="padding: 0.2rem; color: #111827;font-weight:bold">{{ $house->twoWitnessPhone}}</td>
    <td style="padding: 0.2rem;">
        <img src="{{$house->twoWitnessImage}}" width="70px" height="50px" alt="Logo" style="height:50px; width:70px" loading="lazy">
    </td>
    <td style="padding: 0.2rem;">____________</td>
</tr>
@endif

@if(!empty($house->threeWitnessName) || !empty($house->threeWitnessPhone) || !empty($house->threeWitnessImage))
<tr style="border-bottom: 1px solid #e5e7eb;">
    <td style="padding: 0.2rem; color: #111827;font-weight:bold">{{ $house->threeWitnessName}}</td>
    <td style="padding: 0.2rem; color: #111827;font-weight:bold">{{ $house->threeWitnessPhone}}</td>
    <td style="padding: 0.2rem;">
        <img src="{{$house->threeWitnessImage}}" width="70px" height="50px" alt="Logo" style="height:50px; width:70px" loading="lazy">
    </td>
    <td style="padding: 0.2rem;">____________</td>
</tr>
@endif

@if(!empty($house->fourWitnessName) || !empty($house->fourWitnessPhone) || !empty($house->fourWitnessImage))
<tr style="border-bottom: 1px solid #e5e7eb;">
    <td style="padding: 0.2rem; color: #111827;font-weight:bold">{{ $house->fourWitnessName}}</td>
    <td style="padding: 0.2rem; color: #111827;font-weight:bold">{{ $house->fourWitnessPhone}}</td>
    <td style="padding: 0.2rem;">
        <img src="{{$house->fourWitnessImage}}" width="70px" height="50px" alt="Logo" style="height:50px; width:70px" loading="lazy">
    </td>
    <td style="padding: 0.2rem;">____________</td>
</tr>
@endif

@if(!empty($house->fiveWitnessName) || !empty($house->fiveWitnessPhone) || !empty($house->fiveWitnessImage))
<tr style="border-bottom: 1px solid #e5e7eb;">
    <td style="padding: 0.2rem; color: #111827;font-weight:bold">{{ $house->fiveWitnessName}}</td>
    <td style="padding: 0.2rem; color: #111827;font-weight:bold">{{ $house->fiveWitnessPhone}}</td>
    <td style="padding: 0.2rem;">
        <img src="{{$house->fiveWitnessImage}}" width="70px" height="50px" alt="Logo" style="height:50px; width:70px" loading="lazy">
    </td>
    <td style="padding: 0.2rem;">____________</td>
</tr>
@endif

        </tbody>
    </table>
</div>
<p>
Xafiiska Nootaayada Mudug ee sharciga ah, wuxuu qoray cadayntan Guriga lagu kala  gatay  maantay oo ay taariikhdu tahay {{ $house->DateNotaayoHouses }}, waxayna Wareejiyaha  guriga,  iyo lawareegaha Guriga iyo markhaatiyaashu ku saxiixeen Cadayntaan Nootaayada horteeda ayaga oo caafimaad qaba, xiskooduna dhan yahay, cid khasabtayna aysan jirin kadib markii loo akhriyay, waana sharci sugan, waxaana loo kaydiyey nuqul.
</p>
<h1 class="font-semibold text-2xl text-center">             Magaca iyo Saxiixa Sarkaalka Nootaayada:-
             
</h1>

<h1 class="font-semibold text-3xl text-center">Said Abdirahmaan Mohamed _____________</h1>
<div class="border-t border-gray-300 mt-8 pt-4 text-center text-gray-400 italic text-lg font-semibold">
  Mudug Notary Public Contact: <span class="font-normal">Mob: +252907758240/ 661506633 Email Address: 
    <a href="mailto:mudugnotary@gmail.com" class="underline">mudugnotary@gmail.com</a> 
    Address: Amal Plaza, main Road Galkio.</span>
</div>


</body>
</html>