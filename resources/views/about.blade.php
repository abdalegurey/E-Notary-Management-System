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
        <a href="{{route("services")}}" class="block px-4 py-2 text-gray-700 hover:bg-blue-100">Services</a>
       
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
      <a href="{{route("services")}}" class="block px-4 py-2 text-gray-700 hover:bg-blue-100">Services</a>
      <a href="{{ route('about') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-100">About</a>
     
      <a href="{{route("login")}}" class="block px-4 py-2 text-blue-600 hover:bg-blue-100">Login</a>
      
    </div>
  </header>


  <section id="about" class="py-16 mt-8" style="background: linear-gradient(to bottom, #eef2f3, #8e9eab);">
  <div class="container mx-auto px-6 lg:px-16">
    <div class="text-center mb-12">
      <h2 class="text-4xl font-bold text-gray-800 mb-4">
        Who We Are
      </h2>
      <p class="text-lg text-gray-700">
        Discover how we make your journey easier with our unique approach.
      </p>
    </div>
    <div class="flex flex-col lg:flex-row items-center lg:space-x-12">
      <!-- Left Content -->
      <div class="lg:w-1/2 text-center lg:text-left mb-8 lg:mb-0">
        <h3 class="text-3xl font-semibold text-gray-800 mb-4">
          Simplicity Meets Innovation
        </h3>
        <p class="text-lg text-gray-700 leading-relaxed mb-6">
          We believe in creating solutions that simplify your life. Our system is designed to offer seamless services while maintaining the highest standards of quality and reliability.
        </p>
        <a
          href="#contact"
          class="inline-block px-8 py-3 bg-blue-600 text-white font-medium rounded-lg shadow-lg hover:bg-blue-700 transition duration-300"
        >
          Get in Touch
        </a>
      </div>
      <!-- Right Content (Image) -->
      <div class="lg:w-1/2">
        <img
          src="https://images.unsplash.com/photo-1501504905252-473c47e087f8?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nnx8b25saW5lJTIwbm90YXJ5JTIwaW1hZ2VzfGVufDB8fDB8fHww"
          alt="About Us"
          class="rounded-lg shadow-lg"
        />
      </div>
    </div>
  </div>
</section>


<section id="services" class="py-16 bg-gray-100">
  <div class="container mx-auto px-6 lg:px-16">
    <div class="text-center mb-12">
      <h2 class="text-4xl font-bold text-gray-800 mb-4">
        What We Offer
      </h2>
      <p class="text-lg text-gray-700">
        Explore the features and benefits that set us apart from the rest.
      </p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <!-- Service 1 -->
      <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition duration-300">
        <div class="text-blue-600 text-5xl font-bold mb-4">
          01
        </div>
        <h3 class="text-2xl font-semibold text-gray-800 mb-2">
          Custom Solutions
        </h3>
        <p class="text-gray-700 leading-relaxed">
          Tailor-made services to meet your specific needs, ensuring the best outcomes.
        </p>
      </div>
      <!-- Service 2 -->
      <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition duration-300">
        <div class="text-blue-600 text-5xl font-bold mb-4">
          02
        </div>
        <h3 class="text-2xl font-semibold text-gray-800 mb-2">
          Expert Guidance
        </h3>
        <p class="text-gray-700 leading-relaxed">
          Work with experienced professionals who understand your goals and challenges.
        </p>
      </div>
      <!-- Service 3 -->
      <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition duration-300">
        <div class="text-blue-600 text-5xl font-bold mb-4">
          03
        </div>
        <h3 class="text-2xl font-semibold text-gray-800 mb-2">
          Seamless Integration
        </h3>
        <p class="text-gray-700 leading-relaxed">
          Easily integrate our solutions into your existing systems and workflows.
        </p>
      </div>
    </div>
  </div>
</section>

<section id="about-us" class="relative py-16 bg-gradient-to-r from-blue-50 to-blue-100">
  <div class="container mx-auto px-6 lg:px-16">
    <div class="grid grid-cols-1 md:grid-cols-2 items-center gap-12">
      <!-- Text Section -->
      <div>
        <h2 class="text-5xl font-bold text-gray-800 mb-6 leading-tight">
          About <span class="text-blue-600">Our System</span>
        </h2>
        <p class="text-lg text-gray-600 mb-6">
          The Notary Management System is designed to empower notaries and organizations with efficient and secure solutions for document management. We aim to streamline processes, reduce errors, and enhance productivity.
        </p>
        <ul class="list-none space-y-4">
          <li class="flex items-center space-x-4">
            <div class="bg-blue-100 text-blue-600 rounded-full p-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
              </svg>
            </div>
            <span class="text-gray-700 font-medium">Streamlined Document Management</span>
          </li>
          <li class="flex items-center space-x-4">
            <div class="bg-blue-100 text-blue-600 rounded-full p-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
              </svg>
            </div>
            <span class="text-gray-700 font-medium">Secure Data Storage</span>
          </li>
          <li class="flex items-center space-x-4">
            <div class="bg-blue-100 text-blue-600 rounded-full p-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
              </svg>
            </div>
            <span class="text-gray-700 font-medium">Custom Analytics Tools</span>
          </li>
        </ul>
      </div>

      <!-- Image Section -->
      <div class="relative">
        <div class="rounded-lg overflow-hidden shadow-lg">
          <img src="https://images.unsplash.com/photo-1556155092-490a1ba16284?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTl8fG9ubGluZSUyMG5vdGFyeSUyMGltYWdlc3xlbnwwfHwwfHx8MA%3D%3D" alt="About Us Image" class="w-full h-auto">
        </div>
        <div class="absolute top-6 left-6 w-20 h-20 bg-blue-200 rounded-full"></div>
        <div class="absolute bottom-6 right-6 w-24 h-24 bg-blue-300 rounded-full"></div>
      </div>
    </div>
  </div>
</section>




<section id="mission-vision" class="py-16 bg-gray-50">
  <div class="container mx-auto px-6 lg:px-16">
    <div class="text-center mb-12">
      <h2 class="text-4xl font-bold text-gray-800 mb-4">Our <span class="text-blue-600">Mission</span> & <span class="text-green-600">Vision</span></h2>
      <p class="text-lg text-gray-600">
        Empowering organizations to achieve excellence in notary services with innovative technology and a customer-focused approach.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
      <!-- Mission Section -->
      <div class="bg-white shadow-lg rounded-lg p-8 flex flex-col items-center">
        <img src="https://media.istockphoto.com/id/471660919/photo/spy-satellite.webp?a=1&b=1&s=612x612&w=0&k=20&c=15yonRd_cNMHg_65KN_WmbImbttZe7hUkcD49__5cY4=" alt="Mission Image" class="w-32 h-32 rounded-full mb-6">
        <h3 class="text-2xl font-bold text-gray-800 mb-4">Our Mission</h3>
        <p class="text-gray-600 text-center">
          To provide seamless, secure, and efficient solutions for notary management, enabling our clients to focus on what truly matters.
        </p>
      </div>

      <!-- Vision Section -->
      <div class="bg-white shadow-lg rounded-lg p-8 flex flex-col items-center">
        <img src="https://images.unsplash.com/photo-1496449903678-68ddcb189a24?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OHx8dmlzaW9uJTIwaW1hZ2VzfGVufDB8fDB8fHww" alt="Vision Image" class="w-32 h-32 rounded-full mb-6">
        <h3 class="text-2xl font-bold text-gray-800 mb-4">Our Vision</h3>
        <p class="text-gray-600 text-center">
          To become the leading platform for digital notary services, setting new standards for innovation, reliability, and customer satisfaction.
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