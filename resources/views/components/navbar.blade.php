 <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm top-navbar px-4">
     <div class="container-fluid">

         <!-- Page Title -->
         <span class="navbar-brand fw-bold">Dashboard</span>

         <!-- Right Side -->
         <div class="ms-auto d-flex align-items-center">

             <!-- Notification Icon (Optional) -->
             <button class="btn btn-light position-relative me-3">
                 <i class="bi bi-bell fs-5"></i>
                 <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                     3
                 </span>
             </button>

             <!-- User Profile Dropdown -->
             <div class="dropdown">
                 <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
                     id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">

                     <!-- User Avatar -->
                     <img src="https://ui-avatars.com/api/?name=Admin&background=ffc107&color=000" alt="user"
                         width="35" height="35" class="rounded-circle me-2">

                     <!-- User Name -->
                     <strong>Admin</strong>
                 </a>

                 <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="dropdownUser">
                     <li>
                         <a class="dropdown-item" href="#">
                             <i class="bi bi-person me-2"></i> Profile
                         </a>
                     </li>
                     <li>
                         <a class="dropdown-item" href="#">
                             <i class="bi bi-gear me-2"></i> Settings
                         </a>
                     </li>
                     <li>
                         <hr class="dropdown-divider">
                     </li>
                     <li>
                         <a class="dropdown-item text-danger" href="#">
                             <i class="bi bi-box-arrow-right me-2"></i> Logout
                         </a>
                     </li>
                 </ul>
             </div>

         </div>
     </div>
 </nav>
