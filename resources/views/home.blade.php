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

  <!-- Hero Section -->
  <section class="bg-gradient-to-r from-blue-500 via-indigo-600 to-purple-700 pt-20">
  <div class="container mx-auto flex flex-col md:flex-row items-center justify-between py-16 px-6">
    <!-- Text Content -->
    <div class="md:w-1/2 text-center md:text-left text-white">
      <h2 class="text-5xl font-extrabold mb-6">
        Welcome to <span class="text-yellow-300">Notary Management System</span>
      </h2>
      <p class="text-xl mb-8 opacity-90">
        Simplify your notary processes with our fast, reliable, and secure platform. Save time and focus on what matters most.
      </p>
      <div class="flex justify-center md:justify-start space-x-6">
        <a href="#services" class="bg-yellow-500 text-white px-8 py-4 rounded-lg shadow-lg hover:bg-yellow-600 transition">
          Explore Services
        </a>
        <a href="#contact" class="text-yellow-300 border border-yellow-300 px-8 py-4 rounded-lg hover:bg-yellow-500 hover:text-white transition">
          Contact Us
        </a>
      </div>
    </div>

    <!-- Image -->
    <div class="md:w-1/2 mt-10 md:mt-0">
      <img src="https://images.pexels.com/photos/38568/apple-imac-ipad-workplace-38568.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Hero Image" class="rounded-lg shadow-xl transform hover:scale-105 transition-transform">
    </div>
  </div>
</section>


<section class="bg-white pt-20 pb-16">
  <div class="container mx-auto flex flex-col md:flex-row items-center justify-between px-6">
    <!-- Text Content -->
    <div class="md:w-1/2 text-center md:text-left">
      <h2 class="text-4xl font-bold text-gray-800 mb-6">
        Why Choose Our <span class="text-indigo-600">Notary Services?</span>
      </h2>
      <p class="text-lg text-gray-600 mb-8">
        Experience unmatched quality and customer service with our streamlined notary solutions, designed to meet all your needs.
      </p>
      <div class="flex justify-center md:justify-start space-x-4">
        <a href="#features" class="bg-indigo-600 text-white px-8 py-4 rounded-lg shadow-lg hover:bg-indigo-700 transition">
          Learn More
        </a>
        <a href="#signup" class="text-indigo-600 border border-indigo-600 px-8 py-4 rounded-lg hover:bg-indigo-600 hover:text-white transition">
          Get Started
        </a>
      </div>
    </div>

    <!-- Image -->
    <div class="md:w-1/2 mt-10 md:mt-0">
      <img src="https://images.pexels.com/photos/1181245/pexels-photo-1181245.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Notary Services" class="rounded-lg shadow-xl transform hover:scale-105 transition-transform duration-300">
    </div>
  </div>
</section>

<section class="bg-gray-50 py-20">
  <div class="container mx-auto text-center">
    <h2 class="text-4xl font-bold text-gray-800 mb-12">
      Our Core <span class="text-indigo-600">Services</span>
    </h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12">
      <!-- Service 1 -->
      <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-2xl transition-shadow duration-300">
        <img src="https://images.pexels.com/photos/736508/pexels-photo-736508.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Service 1" class="w-full h-48 object-cover rounded-t-lg mb-6">
        <h3 class="text-2xl font-semibold text-gray-800 mb-4">Fast & Reliable</h3>
        <p class="text-gray-600 mb-6">
          We offer speedy notary services, ensuring your documents are processed efficiently and accurately, saving you time and effort.
        </p>
        <a href="#services" class="text-indigo-600 hover:text-indigo-800 transition">Learn More</a>
      </div>
      <!-- Service 2 -->
      <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-2xl transition-shadow duration-300">
        <img src="https://images.pexels.com/photos/1181245/pexels-photo-1181245.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Service 2" class="w-full h-48 object-cover rounded-t-lg mb-6">
        <h3 class="text-2xl font-semibold text-gray-800 mb-4">Secure & Confidential</h3>
        <p class="text-gray-600 mb-6">
          Our platform ensures complete privacy and security for all your notarization needs, with encrypted systems to protect your data.
        </p>
        <a href="#services" class="text-indigo-600 hover:text-indigo-800 transition">Learn More</a>
      </div>
      <!-- Service 3 -->
      <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-2xl transition-shadow duration-300">
        <img src="https://images.pexels.com/photos/38568/apple-imac-ipad-workplace-38568.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Service 3" class="w-full h-48 object-cover rounded-t-lg mb-6">
        <h3 class="text-2xl font-semibold text-gray-800 mb-4">Affordable Pricing</h3>
        <p class="text-gray-600 mb-6">
          We offer competitive prices for all our services, ensuring that you get the best value for your money without compromising quality.
        </p>
        <a href="#services" class="text-indigo-600 hover:text-indigo-800 transition">Learn More</a>
      </div>
    </div>
  </div>
</section>


<section class="bg-gray-50 py-20">
  <div class="container mx-auto text-center">
    <h2 class="text-4xl font-bold text-gray-800 mb-12">
      Frequently Asked <span class="text-indigo-600">Questions</span>
    </h2>
    <div class="max-w-4xl mx-auto">
      <div class="space-y-6">
        <!-- FAQ 1 -->
        <div class="border border-gray-300 rounded-lg overflow-hidden">
          <input type="checkbox" id="faq1" class="hidden peer">
          <label for="faq1" class="flex justify-between items-center bg-white p-6 cursor-pointer">
            <h3 class="text-xl font-semibold text-gray-800">What is the Notary Management System?</h3>
            <span class="text-indigo-600">
              <i class="fas fa-chevron-down peer-checked:rotate-180 transition-transform"></i>
            </span>
          </label>
          <div class="bg-gray-100 p-6 text-left text-gray-600 hidden peer-checked:block">
            Our Notary Management System is a fast, reliable, and secure platform designed to simplify the process of document notarization. It provides a streamlined way for individuals and businesses to get their documents notarized quickly and efficiently.
          </div>
        </div>
        <!-- FAQ 2 -->
        <div class="border border-gray-300 rounded-lg overflow-hidden">
          <input type="checkbox" id="faq2" class="hidden peer">
          <label for="faq2" class="flex justify-between items-center bg-white p-6 cursor-pointer">
            <h3 class="text-xl font-semibold text-gray-800">How do I register for the service?</h3>
            <span class="text-indigo-600">
              <i class="fas fa-chevron-down peer-checked:rotate-180 transition-transform"></i>
            </span>
          </label>
          <div class="bg-gray-100 p-6 text-left text-gray-600 hidden peer-checked:block">
            Registration is simple. Just visit our website, click on the 'Get Started' button, and fill out the necessary details. Once registered, you can access all the features of our Notary Management System.
          </div>
        </div>
        <!-- FAQ 3 -->
        <div class="border border-gray-300 rounded-lg overflow-hidden">
          <input type="checkbox" id="faq3" class="hidden peer">
          <label for="faq3" class="flex justify-between items-center bg-white p-6 cursor-pointer">
            <h3 class="text-xl font-semibold text-gray-800">Is the system secure?</h3>
            <span class="text-indigo-600">
              <i class="fas fa-chevron-down peer-checked:rotate-180 transition-transform"></i>
            </span>
          </label>
          <div class="bg-gray-100 p-6 text-left text-gray-600 hidden peer-checked:block">
            Yes, security is our top priority. Our platform uses encrypted connections to protect your personal and document data. We implement the latest security measures to ensure your information remains safe at all times.
          </div>
        </div>
        <!-- FAQ 4 -->
        <div class="border border-gray-300 rounded-lg overflow-hidden">
          <input type="checkbox" id="faq4" class="hidden peer">
          <label for="faq4" class="flex justify-between items-center bg-white p-6 cursor-pointer">
            <h3 class="text-xl font-semibold text-gray-800">Can I use the service for business purposes?</h3>
            <span class="text-indigo-600">
              <i class="fas fa-chevron-down peer-checked:rotate-180 transition-transform"></i>
            </span>
          </label>
          <div class="bg-gray-100 p-6 text-left text-gray-600 hidden peer-checked:block">
            Absolutely! Our Notary Management System is designed to meet both personal and business needs. Whether you're an individual, a legal professional, or a corporation, our platform provides the tools you need for efficient notarization.
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-20">
  <div class="container mx-auto px-6 md:px-12 text-center">
    <h2 class="text-4xl font-bold mb-8">Why Choose Our <span class="text-yellow-400">Notary Management System</span>?</h2>
    <p class="max-w-3xl mx-auto text-lg mb-12">
      Our platform is designed to make your notary experience seamless, efficient, and secure. Discover the key features that set us apart.
    </p>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <!-- Feature 1 -->
      <div class="bg-white text-gray-800 p-8 rounded-lg shadow-lg">
        <div class="flex items-center justify-center mb-6">
          <i class="fas fa-shield-alt text-4xl text-indigo-600"></i>
        </div>
        <h3 class="text-2xl font-semibold mb-4">Secure Platform</h3>
        <p class="text-gray-600">
          Your data is protected with state-of-the-art encryption, ensuring that your information stays safe and confidential.
        </p>
      </div>
      <!-- Feature 2 -->
      <div class="bg-white text-gray-800 p-8 rounded-lg shadow-lg">
        <div class="flex items-center justify-center mb-6">
          <i class="fas fa-clock text-4xl text-indigo-600"></i>
        </div>
        <h3 class="text-2xl font-semibold mb-4">Time-Saving</h3>
        <p class="text-gray-600">
          Automate your notary tasks and reduce the time spent on paperwork, allowing you to focus on what matters most.
        </p>
      </div>
      <!-- Feature 3 -->
      <div class="bg-white text-gray-800 p-8 rounded-lg shadow-lg">
        <div class="flex items-center justify-center mb-6">
          <i class="fas fa-users text-4xl text-indigo-600"></i>
        </div>
        <h3 class="text-2xl font-semibold mb-4">User-Friendly</h3>
        <p class="text-gray-600">
          Our intuitive interface is designed for users of all levels, ensuring a hassle-free experience for everyone.
        </p>
      </div>
    </div>
    <div class="mt-12">
      <a href="#services" class="bg-yellow-400 text-gray-800 px-8 py-4 rounded-lg shadow hover:bg-yellow-300 transition">
        Learn More
      </a>
    </div>
  </div>
</section>

<section class="bg-gray-100 py-20">
  <div class="container mx-auto px-6 md:px-12 text-center">
    <h2 class="text-4xl font-bold text-gray-800 mb-12">
      What Our Clients Say
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <!-- Testimonial 1 -->
      <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="mb-6">
          <img
            src="https://via.placeholder.com/100"
            alt="Client Photo"
            class="w-20 h-20 rounded-full mx-auto"
          />
        </div>
        <h3 class="text-xl font-semibold text-gray-800 mb-2">John Doe</h3>
        <p class="text-sm text-gray-500 mb-4">CEO, Example Company</p>
        <p class="text-gray-600">
          "The Notary Management System transformed the way we handle
          notarizations. It’s fast, secure, and incredibly easy to use!"
        </p>
      </div>
      <!-- Testimonial 2 -->
      <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="mb-6">
          <img
            src="https://via.placeholder.com/100"
            alt="Client Photo"
            class="w-20 h-20 rounded-full mx-auto"
          />
        </div>
        <h3 class="text-xl font-semibold text-gray-800 mb-2">Jane Smith</h3>
        <p class="text-sm text-gray-500 mb-4">Freelancer</p>
        <p class="text-gray-600">
          "This platform has saved me so much time. I can now focus on my clients
          instead of spending hours on paperwork!"
        </p>
      </div>
      <!-- Testimonial 3 -->
      <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="mb-6">
          <img
            src="https://via.placeholder.com/100"
            alt="Client Photo"
            class="w-20 h-20 rounded-full mx-auto"
          />
        </div>
        <h3 class="text-xl font-semibold text-gray-800 mb-2">Michael Lee</h3>
        <p class="text-sm text-gray-500 mb-4">Legal Consultant</p>
        <p class="text-gray-600">
          "I’ve tried many systems, but this one stands out. The user-friendly
          interface and secure features are unmatched!"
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
