<div id="mySidebar" class="col-auto bg-dark text-white offcanvas-lg offcanvas-start">
        <div class="p-4">
          <a href="#" class="navbar-brand">
            <div class="d-flex align-items-center gap-2">
              <img src="images/EsooFit logo.jpg" alt="EsooFit logo" class="rounded-circle" width="40" height="40">
              <h5 class="mb-0">EsooFit</h5>
            </div>
          </a>
 
          <hr>
           
          <ul class="mynav nav nav-pills flex-column">
            <li class="nav-item mb-3 mt-2">
              <a href="home.php" class="text-decoration-none text-white">
                <i class="bi bi-house-fill me-2"></i>
                Home
              </a>
            </li>
            <li class="nav-item mb-3">
              <a href="" class="text-decoration-none text-white">
                <i class="bi bi-bar-chart-line-fill me-2"></i>
                Dashboard
              </a>
            </li>
            <li class="nav-item mb-3">
              <a href="<?= BASE_URL ?>productcontroller" class="text-decoration-none text-white">
                <i class="bi bi-collection me-2"></i>
                Products
              </a>
            </li>
            <li class="nav-item mb-3">
              <a href="<?= BASE_URL ?>customercontroller" class="text-decoration-none text-white">
                <i class="bi bi-people-fill me-2"></i>
                customers
              </a>
            </li>
            <li class="nav-item mb-3">
              <a href="<?= BASE_URL ?>staffcontroller" class="text-decoration-none text-white">
                <i class="bi  bi-person-badge me-2"></i>
                Staffs
              </a>
            </li>
            <li class="nav-item mb-3">
              <a href="<?= BASE_URL ?>ordercontroller" class="text-decoration-none text-white">
                <i class="bi bi-receipt me-2"></i>
                Orders
              </a>
            </li>
        
          </ul>
 
          <hr>
             
          <div class="dropdown">
            <a href="#" class="text-decoration-none text-white dropdown-toggle d-inline-block align-middle" data-bs-toggle="dropdown">
                 
              <div class="rounded-circle bg-secondary text-center d-inline-block align-middle"
                style="width: 50px; height: 50px; line-height: 50px;">
                <i class="bi bi-person-fill text-white fs-4"></i>
              </div>
               
              <div class="d-inline-block align-middle ms-2 text-start">
                <h6 class="mb-0 text-nowrap">User</h6>
                <small class="text-white-50 text-nowrap d-block">user@email.com</small>
              </div>
                 
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="">Logout</a></li>
            </ul>
          </div>
 
        </div>
      </div>