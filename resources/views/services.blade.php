<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notary Management System </title>


  <link rel="stylesheet" href="{{asset('assets/css/fontawesome.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}" /> 
     <script src="{{asset('assets/js/script.js')}}"></script>
    <script src="{{asset('assets/js/all.min.js')}}"></script> 
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-gray-800">
  <!-- Header -->
  <header class="bg-white shadow-lg fixed w-full top-0 left-0 z-50">
    <div class="container mx-auto flex items-center justify-between py-4 px-6">
      <!-- Logo -->
      <div class="flex items-center space-x-3">
       
        <span class="text-2xl font-bold text-blue-600">Notary Management System</span>
      </div>
      
      <!-- Navigation Links (Desktop) -->
      <nav class="hidden md:flex items-center space-x-6">
        <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 transition">Home</a>
        <a href="#services" class="block px-4 py-2 text-gray-700 hover:bg-blue-100">Services</a>
       
        <a href="{{ route('about') }}" class="text-gray-700 hover:text-blue-600 transition">About</a>
       
      </nav>

      <!-- Action Buttons (Desktop) -->
      <div class="hidden md:flex space-x-4">
        <a href="{{ route('login') }}" class="text-blue-600 border border-blue-600 px-4 py-2 rounded-lg hover:bg-blue-600 hover:text-white transition">Login</a>
        <!-- <a href="#" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">Sign Up</a> -->
      </div>

      <!-- Mobile Menu Button -->
      <button id="mobile-menu-btn" class="md:hidden text-gray-700 hover:text-blue-600 focus:outline-none">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
        </svg>
      </button>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden bg-white shadow-md md:hidden">
      <a href="{{ route('home') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-100">Home</a>
      <a href="#services" class="block px-4 py-2 text-gray-700 hover:bg-blue-100">Services</a>
      <a href="{{ route('about') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-100">About</a>
     
      <a href="{{route("login")}}" class="block px-4 py-2 text-blue-600 hover:bg-blue-100">Login</a>
      
    </div>
  </header>


  
  <section id="services" class="py-16 bg-gray-50 mt-5">
  <div class="container mx-auto px-6 lg:px-16 mt-5">
    <!-- Header -->
    <div class="text-center mb-12">
      <h2 class="text-4xl font-bold text-gray-800 mb-4">Our <span class="text-blue-600">Services</span></h2>
      <p class="text-lg text-gray-600">
        Discover the innovative and reliable solutions we offer to simplify your notary processes.
      </p>
    </div>

    <!-- Service Items -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12">
      <!-- Service 1 -->
      <div class="bg-white shadow-lg rounded-lg p-6 text-center hover:shadow-2xl transition duration-300">
        <img src="https://images.pexels.com/photos/6169161/pexels-photo-6169161.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Document Management" class="w-20 h-20 mx-auto mb-4">
        <h3 class="text-xl font-bold text-gray-800 mb-2">Generate Document </h3>
        <p class="text-gray-600">
          Organize, store, and access all your notary documents efficiently and securely.
        </p>
      </div>

      <!-- Service 2 -->
      <div class="bg-white shadow-lg rounded-lg p-6 text-center hover:shadow-2xl transition duration-300">
        <img src="https://images.pexels.com/photos/48148/document-agreement-documents-sign-48148.jpeg?auto=compress&cs=tinysrgb&w=600" alt="E-Signature" class="w-20 h-20 mx-auto mb-4">
        <h3 class="text-xl font-bold text-gray-800 mb-2">E-Signature Integration</h3>
        <p class="text-gray-600">
          Enable clients to sign documents digitally with ease and confidence.
        </p>
      </div>

      <!-- Service 3 -->
      <div class="bg-white shadow-lg rounded-lg p-6 text-center hover:shadow-2xl transition duration-300">
        <img src="https://images.pexels.com/photos/60504/security-protection-anti-virus-software-60504.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Secure Storage" class="w-20 h-20 mx-auto mb-4">
        <h3 class="text-xl font-bold text-gray-800 mb-2">Secure Storage</h3>
        <p class="text-gray-600">
          Enjoy peace of mind with our encrypted storage for all sensitive notary files.
        </p>
      </div>

      <!-- Service 4 -->
      <div class="bg-white shadow-lg rounded-lg p-6 text-center hover:shadow-2xl transition duration-300">
        <img src="https://images.pexels.com/photos/16368540/pexels-photo-16368540/free-photo-of-photo-of-a-laptop-screen-with-google-main-page-on-it.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Client Collaboration" class="w-20 h-20 mx-auto mb-4">
        <h3 class="text-xl font-bold text-gray-800 mb-2">Search</h3>
        <p class="text-gray-600">
        In your Notary Management System, adding a search feature for services allows users to quickly find specific services offered by the system, enhancing usability and efficiency. Below is a breakdown of how the search functionality can be implemented and how it operates:
        </p>
      </div>

      <!-- Service 5 -->
      <div class="bg-white shadow-lg rounded-lg p-6 text-center hover:shadow-2xl transition duration-300">
        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8ZGFzaGJvYXJkJTIwaW1hZ2VzfGVufDB8fDB8fHww" alt="Analytics Dashboard" class="w-20 h-20 mx-auto mb-4">
        <h3 class="text-xl font-bold text-gray-800 mb-2">Analytics Dashboard</h3>
        <p class="text-gray-600">
          Get insights into your notary operations with our powerful analytics tools.
        </p>
      </div>

      <!-- Service 6 -->
      <div class="bg-white shadow-lg rounded-lg p-6 text-center hover:shadow-2xl transition duration-300">
        <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8bWFuYWdlbWVudHxlbnwwfHwwfHx8MA%3D%3D" alt="Appointment Management" class="w-20 h-20 mx-auto mb-4">
        <h3 class="text-xl font-bold text-gray-800 mb-2">CRUD Opeartion</h3>
        <p class="text-gray-600">
        CRUD operations (Create, Read, Update, and Delete) are the basic operations for managing data in most applications.
        </p>
      </div>
    </div>
  </div>
</section>


@include('layouts.footer')

  <!-- Script for Mobile Menu -->
  <script>
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    
    mobileMenuBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
    });

    function toggleAnswer(answerId) {
    const answer = document.getElementById(answerId);
    const icon = answer.previousElementSibling.querySelector('i');
    if (answer.classList.contains('hidden')) {
      answer.classList.remove('hidden');
      icon.classList.remove('fa-chevron-down');
      icon.classList.add('fa-chevron-up');
    } else {
      answer.classList.add('hidden');
      icon.classList.remove('fa-chevron-up');
      icon.classList.add('fa-chevron-down');
    }
  }
  </script>

  </body>
  </html>