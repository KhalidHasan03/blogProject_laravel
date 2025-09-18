         <div class="header_main">

   {{-- Mobile View --}}
            <div class="mobile_menu">
               <nav class="navbar navbar-expand-lg navbar-light bg-light">
                  <div class="logo_mobile"><a href="index.html"><img src="images/logo.png"></a></div>
                  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                  <span class="navbar-toggler-icon"></span>
                  </button>
                  <div class="collapse navbar-collapse" id="navbarNav">
                     <ul class="navbar-nav">
                        <li class="nav-item">
                           <a class="nav-link" href="{{ url('home') }}">Home</a>
                        </li>
                        <li class="nav-item">
                           <a class="nav-link" href="{{ url('about') }}">About</a>
                        </li>
                        
                        <li class="nav-item">
                           <a class="nav-link " href="blog.html">Blog</a>
                        </li>

                        @if (Route::has('login'))

                        @auth
                           
                           <li class="nav-item">
                              <a href="{{ url('create_post') }}" class="nav-link text-white hover-orange" style="font-size: 20px;">Create Post</a>
                           </li>
                           <li class="nav-item">
                              <a href="{{ url('my_post') }}" class="nav-link text-white hover-orange" style="font-size: 20px;">My Posts</a>
                           </li>
                           <li class="nav-item">
                              <a href="#" class="nav-link text-white hover-orange" 
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                       Logout
                              </a>

                              <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                 @csrf
                              </form>
                           </li>
                        @else


                           <li class="nav-item">
                              <a href="{{ route('login') }}" class="nav-link text-white hover-orange" style="font-size: 20px;">Login</a>
                           </li>
                           <li class="nav-item">
                              <a href="{{ route('register') }}" class="nav-link text-white hover-orange" style="font-size: 20px;">Register</a>
                           </li>
                        @endauth

                        @endif

                     </ul>
                  </div>
               </nav>
            </div>
            

   {{-- Dextop View --}}
            <div class="container-fluid">
               <div class="logo"><a href="index.html"><img src="images/logo.png"></a></div>
               <div class="menu_main">
                  <ul>
                     <li class="active"><a href="{{ url('home') }}">Home</a></li>
                     <li><a href="{{ url('about') }}">About</a></li>
                     <li><a href="#">Blog</a></li>
                     @if (Route::has('login'))

                     @auth

                     <li><a href="{{ url('create_post') }}">Create Post</a></li>
                     
                     <li><a href="{{ url('my_post') }}">My Posts</a></li>


                     {{-- This is responsible for LogOut --}}
                     <li>
                        <x-app-layout>
                        </x-app-layout>
                     </li>

                     @else
                     <li ><a href="{{ route('login') }}">Login</a></li>

                     <li><a href="{{ route('register') }}">Register</a></li>

                     @endauth

                     @endif

                  </ul>
               </div>
            </div>
         </div>      
      