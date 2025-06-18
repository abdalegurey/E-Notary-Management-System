<aside class="fixed inset-y-0 left-0 z-40 w-64 transform -translate-x-full bg-gray-800 text-white transition-transform duration-300 lg:relative lg:translate-x-0 mt-10">
  <nav class="flex-1 overflow-y-auto max-h-screen"> <!-- Added overflow-y-auto and max-h-screen -->
    <ul class="mt-12 flex flex-col">
      <!-- Item 10 -->
<li class="relative transition">
  <div class="relative m-2 flex items-center rounded-xl border-b-4 border-gray-300 bg-gray-50 py-3 pl-5 text-sm text-gray-500">
    <span class="mr-5 flex w-5 text-gray-500">
      <i class="fa-solid fa-chart-line"></i>
      
    
    </span>
    <a href="{{route("dashboard")}}">Dashboard</a>
  </div>
</li>

      <!-- Item 1 -->
      <li class="relative transition">
        <input class="peer hidden" type="checkbox" id="menu-1" />
        <div class="relative m-2 flex items-center rounded-xl border-b-4 border-gray-300 bg-gray-50 py-3 pl-5 text-sm text-gray-500">
          <span class="mr-5 flex w-5 text-gray-500">
          <i class="fa-solid fa-globe"></i>

          </span>
       Dhulka
          <label for="menu-1" class="absolute inset-0 h-full w-full cursor-pointer"></label>
        </div>
        <ul class="duration-400 peer-checked:max-h-96 m-2 flex max-h-0 flex-col overflow-hidden rounded-2xl bg-gray-100 transition-all duration-300">
          <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
            
         <a href="{{route("admin.Earth.index")}}"> Earth</a>
        
        </li>
          <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
            <a href="{{route("admin.Earth.search")}}">Search</a>
          </li>
          <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
            <a href="{{route("admin.Earth.dashboard")}}">Dashboard</a>
          </li>
        </ul>
      </li>

      <!-- Item 2 -->
      <li class="relative transition">
        <input class="peer hidden" type="checkbox" id="menu-2" />
        <div class="relative m-2 flex items-center rounded-xl border-b-4 border-gray-300 bg-gray-50 py-3 pl-5 text-sm text-gray-500">
          <span class="mr-5 flex w-5 text-gray-500">
          <i class="fa-solid fa-house"></i>
          </span>
         Guri
          <label for="menu-2" class="absolute inset-0 h-full w-full cursor-pointer"></label>
        </div>
        <ul class="duration-400 peer-checked:max-h-96 m-2 flex max-h-0 flex-col overflow-hidden rounded-2xl bg-gray-100 transition-all duration-300">
          <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
            <a href="{{ route("admin.Houses.index")}}">Houses</a>
          </li>
          <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
            <a href="{{route("admin.Houses.search")}}">Search</a>
          </li>
          <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
            <a href="{{route("admin.Houses.dashboard")}}">Dashboard</a>
          </li>
        </ul>
      </li>

      <!-- Item 3 -->
<li class="relative transition">
  <input class="peer hidden" type="checkbox" id="menu-3" />
  <div class="relative m-2 flex items-center rounded-xl border-b-4 border-gray-300 bg-gray-50 py-3 pl-5 text-sm text-gray-500">
    <span class="mr-5 flex w-5 text-gray-500">
    <i class="fa-solid fa-car"></i>
    </span>
Gaari
    <label for="menu-3" class="absolute inset-0 h-full w-full cursor-pointer"></label>
  </div>
  <ul class="duration-400 peer-checked:max-h-96 m-2 flex max-h-0 flex-col overflow-hidden rounded-2xl bg-gray-100 transition-all duration-300">
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
      <a href="{{route("admin.cars.index")}}">Gaari</a>
    </li>
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">

    <a href="{{route("admin.Cars.search")}}">Search</a>
    </li>
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">

    <a href="{{route("admin.Cars.dashboard")}}">Dashboard</a>
    </li>
  </ul>
</li>

<!-- Item 4 -->
<li class="relative transition">
  <input class="peer hidden" type="checkbox" id="menu-4" />
  <div class="relative m-2 flex items-center rounded-xl border-b-4 border-gray-300 bg-gray-50 py-3 pl-5 text-sm text-gray-500">
    <span class="mr-5 flex w-5 text-gray-500">
    <i class="fa-solid fa-building"></i>
    </span>
 Wakaalad
    <label for="menu-4" class="absolute inset-0 h-full w-full cursor-pointer"></label>
  </div>
  <ul class="duration-400 peer-checked:max-h-96 m-2 flex max-h-0 flex-col overflow-hidden rounded-2xl bg-gray-100 transition-all duration-300">
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
      
    <a href="{{route("admin.Wakaalad.index")}}">Wakaalad</a>
  
  </li>
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
     <a href="{{route("admin.Wakaalads.search")}}">Search</a>
    
    </li>

    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
     <a href="{{route("admin.Wakaalads.dashboard")}}">Dashboard</a>
    
    </li>
  </ul>
</li>


<!-- Item 5 -->
<li class="relative transition">
  <input class="peer hidden" type="checkbox" id="menu-5" />
  <div class="relative m-2 flex items-center rounded-xl border-b-4 border-gray-300 bg-gray-50 py-3 pl-5 text-sm text-gray-500">
    <span class="mr-5 flex w-5 text-gray-500">
    <i class="fa-solid fa-shield"></i>
    </span>
Damiin
    <label for="menu-5" class="absolute inset-0 h-full w-full cursor-pointer"></label>
  </div>
  <ul class="duration-400 peer-checked:max-h-96 m-2 flex max-h-0 flex-col overflow-hidden rounded-2xl bg-gray-100 transition-all duration-300">
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">

    <a href="{{route("admin.Damiinka.index")}}">Damiin</a>
    </li>
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
     <a href="{{route("admin.Damiin.search")}}">Search</a>
    
    </li>

    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
     <a href="{{route("admin.Damiin.dashboard")}}">Dashboard</a>
    
    </li>
  </ul>
</li>

<!-- Item 6 -->
<li class="relative transition">
  <input class="peer hidden" type="checkbox" id="menu-6" />
  <div class="relative m-2 flex items-center rounded-xl border-b-4 border-gray-300 bg-gray-50 py-3 pl-5 text-sm text-gray-500">
    <span class="mr-5 flex w-5 text-gray-500">
    <i class="fa-solid fa-phone"></i>
    </span>
   kaararka
    <label for="menu-6" class="absolute inset-0 h-full w-full cursor-pointer"></label>
  </div>
  <ul class="duration-400 peer-checked:max-h-96 m-2 flex max-h-0 flex-col overflow-hidden rounded-2xl bg-gray-100 transition-all duration-300">
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
      
  <a href="{{route("admin.kaar.index")}}">kaararka</a>
  
  </li>
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
     <a href="{{route("admin.Kaar.search")}}">Search</a>
    
    </li>

    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
     <a href="{{route("admin.Kaar.dashboard")}}">Dashboard</a>
    
    </li>
  </ul>
</li>

<!-- Item 7 -->
<li class="relative transition">
  <input class="peer hidden" type="checkbox" id="menu-7" />
  <div class="relative m-2 flex items-center rounded-xl border-b-4 border-gray-300 bg-gray-50 py-3 pl-5 text-sm text-gray-500">
    <span class="mr-5 flex w-5 text-gray-500">
    <i class="fa-solid fa-pencil-alt"></i>
    </span>
    Hashiis
    <label for="menu-7" class="absolute inset-0 h-full w-full cursor-pointer"></label>
  </div>
  <ul class="duration-400 peer-checked:max-h-96 m-2 flex max-h-0 flex-col overflow-hidden rounded-2xl bg-gray-100 transition-all duration-300">
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
      
   <a href="{{route("admin.Hashiis.index")}}">Hashiis</a>
  
  </li>
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
      
   <a href="{{route("admin.Hashiis.search")}}">Search</a>
  
  
  </li>

  <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
      
   <a href="{{route("admin.Hashiis.dashboard")}}">Dashboard</a>
     
     
     </li>

  
  </ul>
</li>

<!-- Item 8 -->
<li class="relative transition">
  <input class="peer hidden" type="checkbox" id="menu-8" />
  <div class="relative m-2 flex items-center rounded-xl border-b-4 border-gray-300 bg-gray-50 py-3 pl-5 text-sm text-gray-500">
    <span class="mr-5 flex w-5 text-gray-500">
    <i class="fa-solid fa-money-bill-wave"></i>
    </span>
    Rahan
    <label for="menu-8" class="absolute inset-0 h-full w-full cursor-pointer"></label>
  </div>
  <ul class="duration-400 peer-checked:max-h-96 m-2 flex max-h-0 flex-col overflow-hidden rounded-2xl bg-gray-100 transition-all duration-300">
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">

    <a href="{{route("admin.Rahan.index")}}">Rahan</a>



    </li>
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
      <a href="{{route("admin.Rahan.search")}}">Search</a>


    </li>

    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
      <a href="{{route("admin.Rahan.dashboard")}}">Dashboard</a>


    </li>
  </ul>
</li>

<!-- Item 9 -->
<li class="relative transition">
  <input class="peer hidden" type="checkbox" id="menu-9" />
  <div class="relative m-2 flex items-center rounded-xl border-b-4 border-gray-300 bg-gray-50 py-3 pl-5 text-sm text-gray-500">
    <span class="mr-5 flex w-5 text-gray-500">
    <i class="fa-solid fa-user-tie"></i>
    </span>
  Damaanad Shaqaalle
    <label for="menu-9" class="absolute inset-0 h-full w-full cursor-pointer"></label>
  </div>
  <ul class="duration-400 peer-checked:max-h-96 m-2 flex max-h-0 flex-col overflow-hidden rounded-2xl bg-gray-100 transition-all duration-300">
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
     <a href="{{route("admin.DamaanadShaqaale.index")}}">Damaanada Shaqaalaha</a>
    
    </li>
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
      <a href="{{route("admin.DamaanadShaqaale.search")}}">Search</a>
    
    </li>

    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
      <a href="{{route("admin.DamaanadShaqaale.dashboard")}}">Dashboard</a>
    
    </li>
  </ul>


  
</li>


<!-- Item 10 -->
<li class="relative transition">
  <input class="peer hidden" type="checkbox" id="menu-10" />
  <div class="relative m-2 flex items-center rounded-xl border-b-4 border-gray-300 bg-gray-50 py-3 pl-5 text-sm text-gray-500">
    <span class="mr-5 flex w-5 text-gray-500">
    <i class="fa-solid fa-file-signature"></i>
    </span>
   Codsi AkoonFurid
    <label for="menu-10" class="absolute inset-0 h-full w-full cursor-pointer"></label>
  </div>
  <ul class="duration-400 peer-checked:max-h-96 m-2 flex max-h-0 flex-col overflow-hidden rounded-2xl bg-gray-100 transition-all duration-300">
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">

   <a href="{{route("admin.CodsiAkoonFurid.index")}}"> Codsi Akoon furid</a>
    </li>
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
   <!-- #region a-->
    <a href="{{route("admin.CodsiAkoonFurid.search")}}">Search</a>

    
    </li>

    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
   <!-- #region a-->
    <a href="{{route("admin.CodsiAkoonFurid.dashboard")}}">Dashboard</a>

    
    </li>



  </ul>
</li>

<li class="relative transition">
  <input class="peer hidden" type="checkbox" id="menu-11" />
  <div class="relative m-2 flex items-center rounded-xl border-b-4 border-gray-300 bg-gray-50 py-3 pl-5 text-sm text-gray-500">
    <span class="mr-5 flex w-5 text-gray-500">
    <i class="fa-solid fa-star"></i>
    </span>
   Suberloogo
    <label for="menu-11" class="absolute inset-0 h-full w-full cursor-pointer"></label>
  </div>
  <ul class="duration-400 peer-checked:max-h-96 m-2 flex max-h-0 flex-col overflow-hidden rounded-2xl bg-gray-100 transition-all duration-300">
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
      <a href="{{route("admin.Suberlogo.index")}}">Suberloogo</a>
    </li>
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
     <a href="{{route("admin.Suberlogo.search")}}">Search</a>
    </li>

    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
     <a href="{{route("admin.Suberlogo.dashboard")}}">Dashboard</a>
    </li>
  </ul>
</li>


<li class="relative transition">
  <input class="peer hidden" type="checkbox" id="menu-12" />
  <div class="relative m-2 flex items-center rounded-xl border-b-4 border-gray-300 bg-gray-50 py-3 pl-5 text-sm text-gray-500">
    <span class="mr-5 flex w-5 text-gray-500">
    <i class="fas fa-check-circle"></i>
    </span>
    
    CadaynDhul/Guri
    <label for="menu-12" class="absolute inset-0 h-full w-full cursor-pointer"></label>
  </div>
  <ul class="duration-400 peer-checked:max-h-96 m-2 flex max-h-0 flex-col overflow-hidden rounded-2xl bg-gray-100 transition-all duration-300">
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
      <a href="{{route("admin.CadaynDhul.index")}}">CadaynDhul/Guri</a>
    </li>
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
      
    <a href="{{route("admin.cadaynDhul.search")}}">Search</a>
    
    </li>

    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
      
      <a href="{{route("admin.cadaynDhul.dashboard")}}">Dashboard</a>
      

      </li>

    
    
  </ul>

</li>

<!-- Item 13 -->
<li class="relative transition">
  <input class="peer hidden" type="checkbox" id="menu-13" />
  <div class="relative m-2 flex items-center rounded-xl border-b-4 border-gray-300 bg-gray-50 py-3 pl-5 text-sm text-gray-500">
    <span class="mr-5 flex w-5 text-gray-500">
    <i class="fas fa-taxi"></i> 
    </span>
   Cadayn Gaari
    <label for="menu-13" class="absolute inset-0 h-full w-full cursor-pointer"></label>
  </div>
  <ul class="duration-400 peer-checked:max-h-96 m-2 flex max-h-0 flex-col overflow-hidden rounded-2xl bg-gray-100 transition-all duration-300">
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
     <a href="{{ route("admin.CadaynGaari.index") }}">Cadayn Gaari</a>
    
    </li>
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
     <a href="{{ route("admin.CadaynGaari.search") }}">Search</a>
    </li>

    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
     <a href="{{ route("admin.CadaynGaari.dashboard") }}">Dashboard</a>
    </li>
  </ul>
</li>

<!-- Item 14 -->
<li class="relative transition">
  <input class="peer hidden" type="checkbox" id="menu-14" />
  <div class="relative m-2 flex items-center rounded-xl border-b-4 border-gray-300 bg-gray-50 py-3 pl-5 text-sm text-gray-500">
    <span class="mr-5 flex w-5 text-gray-500">
    <i class="fas fa-qrcode"></i>
    </span>
  Scans
    <label for="menu-14" class="absolute inset-0 h-full w-full cursor-pointer"></label>
  </div>
  <ul class="duration-400 peer-checked:max-h-96 m-2 flex max-h-0 flex-col overflow-hidden rounded-2xl bg-gray-100 transition-all duration-300">
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
      <a href="{{ route("admin.scan.index") }}">Scans</a>
    </li>
    <li class="m-2 flex cursor-pointer rounded-xl py-3 pl-5 text-sm text-gray-500 hover:bg-white">
      <a href="{{ route("admin.scan.search") }}">Search</a>
    </li>
  </ul>
</li>





      <!-- Additional menu items (3 to 9) go here as in the previous code -->

    </ul>
  </nav>
</aside>
