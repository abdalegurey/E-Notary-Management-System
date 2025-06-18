<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>{{ $OtherServices ?? 'Notary Management System' }}</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{asset('assets/css/fontawesome.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}" /> 
     <script src="{{asset('assets/js/script.js')}}"></script>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script src="{{asset('assets/js/all.min.js')}}"></script> 
    @vite('resources/css/app.css')

  <!-- Scripts -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <style>
    :root {
      font-family: 'Source Sans Pro';
    }
    main#dashboard-main::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }
    main#dashboard-main::-webkit-scrollbar-thumb {
      border-radius: 9999px;
      background-color: rgb(156 163 175 / 0.75);
    }
    main#dashboard-main::-webkit-scrollbar-track {
      box-shadow: inset 0 0 5px rgb(156 163 175 / 0.75);
      border-radius: 10px;
    }
  </style>
</head>
<body class="font-sans antialiased bg-slate-200">

<div class="flex h-screen">
  <!-- Sidebar -->
  @include("layouts.admin-sidebar")

  <!-- Main Layout -->
  <div class="flex h-full w-full flex-col">
    <!-- Navbar -->
  @include('layouts.navigation')

    <!-- Content -->
    <div class="h-full overflow-hidden pt-20" style="">
      <main id="dashboard-main" class="h-[calc(100vh-10rem)] overflow-auto px-4 py-10">
        {{ $slot }}
      </main>
    </div>
  </div>
</div>

<script>

const menuButton = document.getElementById('menu-button');
  const sidebar = document.querySelector('aside');

  menuButton.addEventListener('click', () => {
    sidebar.classList.toggle('-translate-x-full');
  });

  const labelshaygaMuraabaxada=document.querySelector("#labelshaygaMuraabaxada");
  const shaygaMuraabaxada=document.querySelector("#shaygaMuraabaxada");
  const NoocaMaalgelinta=document.querySelector("#NoocaMaalgelinta");

  function change(){
    if(NoocaMaalgelinta.value === "Muraabaxo"){
      shaygaMuraabaxada.style.display = 'block';
      labelshaygaMuraabaxada.style.display = 'block';
      console.log("Muraabaxo")

    }else{
      shaygaMuraabaxada.style.display = 'none';
      labelshaygaMuraabaxada.style.display = 'none';
      console.log("Maalgelinta")
    }
  }

  NoocaMaalgelinta.addEventListener("change", change)

 

  document.addEventListener("DOMContentLoaded", function() {
   
   const queryField = document.getElementById('query');
   if (queryField) {
       queryField.value = '';
   }
    })
</script>

</body>
</html>
