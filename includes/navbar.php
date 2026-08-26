<nav class="navbar navbar-expand-lg fixed-top navbar-custom" id="mainNavbar">
    <div class="container position-relative d-flex align-items-center">
        <!-- Left: Logo Only -->
        <a class="navbar-brand p-0 m-0" href="index.php" style="flex: 1;">
            <img src="assets/images/logo.png" alt="" style="height: 50px; width: auto; object-fit: contain;">
        </a>
        
        <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <i class="bi bi-list fs-1"></i>
        </button>

        <!-- Center: Navigation Menu -->
        <div class="collapse navbar-collapse justify-content-center" id="navbarContent" style="flex: 2;">
            <ul class="navbar-nav mb-2 mb-lg-0 text-center">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page_name ?? '') === 'home' ? 'active' : ''; ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page_name ?? '') === 'about' ? 'active' : ''; ?>" href="about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page_name ?? '') === 'services' ? 'active' : ''; ?>" href="services.php">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page_name ?? '') === 'products' ? 'active' : ''; ?>" href="products.php">Product</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page_name ?? '') === 'opportunities' ? 'active' : ''; ?>" href="#">Opportunities</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page_name ?? '') === 'blog' ? 'active' : ''; ?>" href="blog.php">Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page_name ?? '') === 'contact' ? 'active' : ''; ?>" href="contact.php">Contact</a>
                </li>
            </ul>

        </div>

        <!-- Right Side: Spacer for Perfect Centering -->
        <div class="d-none d-lg-block" style="flex: 1;"></div>
    </div>
</nav>
