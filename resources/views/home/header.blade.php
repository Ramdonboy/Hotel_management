 <!-- header inner -->
         <div class="header">
            <div class="container">
               <div class="row">
                  <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col logo_section">
                     <div class="full">
                        <div class="center-desk">
                           <div class="logo">
                              <a href="{{ url('/') }}"><img src="images/logo.png" alt="#" /></a>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-9 col-lg-9 col-md-9 col-sm-9">
                     <nav class="navigation navbar navbar-expand-md navbar-dark ">
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExample04" aria-controls="navbarsExample04" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarsExample04">
<ul class="navbar-nav ml-auto">

   <li class="nav-item">
      <a class="nav-link active" href="{{ url('/') }}">Home</a>
   </li>

   <li class="nav-item">
      <a class="nav-link" href="about.html">About</a>
   </li>

   <li class="nav-item">
      <a class="nav-link" href="{{ url('our_rooms') }}">Our Rooms</a>
   </li>

   <li class="nav-item">
      <a class="nav-link" href="{{ url('hotel_gallary') }}">Gallery</a>
   </li>

   

   <li class="nav-item">
      <a class="nav-link" href="{{ url('hotel_contact') }}">Contact Us</a>
   </li>

   @guest
   <li class="nav-item">
      <a class="btn btn-success ml-2" href="{{ route('login') }}">LOGIN</a>
   </li>

   <li class="nav-item">
      <a class="btn btn-primary ml-2" href="{{ route('register') }}">REGISTER</a>
   </li>
   @endguest

   @auth
<x-app-layout>

</x-app-layout>
   @endauth

</ul>
                        </div>
                     </nav>
                  </div>
               </div>
            </div>
         </div>