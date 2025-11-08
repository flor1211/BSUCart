<nav class="navbar navbar-expand-lg py-1">
  <div class="container">
    <a class="navbar-brand nav-link text-white" href="homepage.php">
      <i class="bi bi-cart3"></i> BSU Cart
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item">
          <a class="nav-link" href="./cart.php">
            <i class="bi bi-cart"></i> Cart
          </a>
        </li>

        <?php if (isset($_SESSION['user_id'])): ?>
          <!-- Dropdown for logged-in user -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="accountDropdown"
              role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-person-circle me-1"></i>
              <?php echo htmlspecialchars($_SESSION['user_fullname'] ?? 'Student'); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="accountDropdown" style="min-width: 200px;">
              <li class="dropdown-header text-center fw-bold">
                <?php echo htmlspecialchars($_SESSION['user_fullname'] ?? 'Student'); ?>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="./account.php"><i class="bi bi-bag"></i> My Orders</a></li>
              <li><a class="dropdown-item" href="./account.php"><i class="bi bi-person"></i> My Profile</a></li>
              <li><a class="dropdown-item" href="./settings.php"><i class="bi bi-gear"></i> Settings</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="./../api/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Log Out</a></li>
            </ul>
          </li>
        <?php else: ?>
          <!-- If not logged in -->
          <li class="nav-item">
            <a class="nav-link" href="./signIn.php">
              <i class="bi bi-person-circle"></i> Sign In
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
