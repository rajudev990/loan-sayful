 <!-- Navbar -->
 <div id="sidebar">
     <div class="d-flex justify-content-between align-items-center mb-4">
         <h5 class="text-white m-0">Menu</h5>
         <span class="close-btn" onclick="toggleSidebar()">&times;</span>
     </div>
     <ul class="list-unstyled">
         <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
         <li class="nav-item"><a class="nav-link active" href="#about">About</a></li>
         <li class="nav-item"><a class="nav-link active" href="#gallery">Gallery</a></li>

         <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>

         <!-- Category Dropdown -->
         <li class="nav-item">
             <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
                 href="#catSubmenu" role="button" aria-expanded="false" aria-controls="catSubmenu">
                 Services
                 <i class="bi bi-chevron-down text-white"></i>
             </a>
             <ul class="collapse list-unstyled ps-3" id="catSubmenu">
                 <li><a class="nav-link" href="#">Building Construction</a></li>
                 <li><a class="nav-link" href="#">Renovation</a></li>
                 <li><a class="nav-link" href="#">Road & Bridge</a></li>
                 <li><a class="nav-link" href="#">Interior Design</a></li>
             </ul>
         </li>
     </ul>
 </div>


 <!-- Navbar -->
 <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
     <div class="container d-flex justify-content-between align-items-center py-2">
         <!-- Small Device Hamburger -->
         <button class="btn d-lg-none" type="button" onclick="toggleSidebar()">
             <span class="navbar-toggler-icon"></span>
         </button>

         <!-- Logo -->
         <a class="navbar-brand fw-bold" href="#">Construction</a>

         <!-- Search Box Large -->

         <!-- Right Menu -->
         <div class="d-flex align-items-center">
             <!-- Cart Icon Small -->


             <!-- Large Device Menu -->
             <ul class="navbar-nav d-none d-lg-flex">
                 <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                 <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                 <li class="nav-item dropdown">
                     <a class="nav-link dropdown-toggle" href="#" role="button"
                         data-bs-toggle="dropdown">Services</a>
                     <ul class="dropdown-menu">
                         <li><a class="dropdown-item" href="#">Building Construction</a></li>
                         <li><a class="dropdown-item" href="#">Renovation</a></li>
                         <li><a class="dropdown-item" href="#">Road & Bridge</a></li>
                         <li><a class="dropdown-item" href="#">Interior Design</a></li>
                     </ul>
                 </li>
                 <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
                 <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>

                 <li class="nav-item ms-2">
                     <a href="https://wa.me/8801729-345196 " target="_blank" class="btn btn-quote">Get a Quote</a>
                 </li>

             </ul>
             <!-- Cart Icon Small -->

         </div>
     </div>
 </nav>