  <input type="checkbox" id="sidebar-toggle">

  <div class="sidebar">
    <div class="sidebar-brand">
      <!-- <div class="brand-flex">
        <img src="/bsucart/public/assets/images/rgo-logo.png" width="40px" alt="">
        
        <div class="brand-icons">
          <span class="las la-bell"></span>
          <span class="las la-user-circle"></span>
        </div>
      </div> -->
    </div>

    <div class="sidebar-main">
      <div class="sidebar-user">
        <img src="/bsucart/public/assets/images/rgo-logo.jpg" alt="">
        <div>
          <h3 class="mt-3" ><?= htmlspecialchars($_SESSION['user_fullname']) ?></h3>
          <span><?= htmlspecialchars($_SESSION['user_email']) ?></span>
        </div>
      </div>

      <div class="sidebar-menu">
        <!-- <div class="menu-head">
          <span>Dashboard</span>
        </div>
        <ul>
          <li>
            <a href="/bsucart/public/staff/dashboard.php">
              <span class="las la-chart-pie"></span>
              Dashbaord
            </a>
          </li>
        </ul> -->
        <div class="menu-head">
          <span>DASHBOARD</span>
        </div>
        <ul>
          <!-- <li>
            <a href="/bsucart/public/staff/dashboard.php">
              <span class="las la-chart-pie"></span>
              Dashbaord
            </a>
          </li> -->
          <li>
            <a href="/bsucart/public/staff/orders.php">
              <span class="las la-shopping-cart"></span>
              All Orders
            </a>
          </li>
        </ul>
        <div class="menu-head">
          <span>ORDERS</span>
        </div>
        <ul>
          <li>
            <a href="/bsucart/public/staff/orders/pendingOrders.php">
              <span class="las la-envelope"></span>
              Pending Orders
            </a>
          </li>
          <li>
            <a href="/bsucart/public/staff/orders/approvedOrders.php">
              <span class="las la-envelope"></span>
              Aproved Orders
            </a>
          </li>
          <li>
            <a href="/bsucart/public/staff/orders/readytopickupOrders.php">
              <span class="las la-envelope"></span>
              Ready to Pick Up Orders
            </a>
          </li>
          <li>
            <a href="/bsucart/public/staff/orders/completedOrders.php">
              <span class="las la-envelope"></span>
              Completed Orders
            </a>
          </li>
          <li>
            <a href="/bsucart/public/staff/orders/rejectedOrders.php">
              <span class="las la-envelope"></span>
              Rejected Orders
            </a>
          </li>
          <li>
            <a href="/bsucart/public/staff/orders/cancelledOrders.php">
              <span class="las la-envelope"></span>
              Cancelled Orders
            </a>
          </li>

          <!-- <li>
            <a href="orderlogging.php">
              <span class="las la-envelope"></span>
              Order Logging
            </a>
          </li> -->
        </ul>
        <div class="menu-head">
          <span>INVENTORY</span>
        </div>
        <ul>
          <li>
            <a href="/bsucart/public/staff/products.php">
              <span class="las la-calendar"></span>
              All Products
            </a>
          </li>
          <li>
            <a href="/bsucart/public/staff/productVariations.php">
              <span class="las la-calendar"></span>
              All Product Variations
            </a>
          </li>
          <li>
            <a href="/bsucart/public/staff/categories.php">
              <span class="las la-users"></span>
              All Categories
            </a>
          </li>
        </ul>
        <!-- <div class="menu-head">
          <span>INVENTORY</span>
        </div>
        <ul>
          <li>
            <a href="/bsucart/public/staff/transactions.php">
              <span class="las la-calendar"></span>
              Transactions
            </a>
          </li>
          <li>
            <a href="/bsucart/public/staff/refunds.php">
              <span class="las la-users"></span>
              Refunds
            </a>
          </li>
        </ul> -->
        <!-- <div class="menu-head">
          <span>USERS</span>
        </div>
        <ul>
          <li>
            <a href="">
              <span class="las la-shopping-cart"></span>
              Students
            </a>
          </li>
          <li>
            <a href="">
              <span class="las la-envelope"></span>
              Staff
            </a>
          </li>
          <li>
            <a href="">
              <span class="las la-check-circle"></span>
              Admin
            </a>
          </li>
        </ul> -->
        <!-- <div class="menu-head">
          <span>Reports</span>
        </div>
        <ul>
          <li>
            <a href="/bsucart/public/staff/reports.php">
              <span class="las la-shopping-cart"></span>
              Reports
            </a>
          </li>
        </ul> -->
      </div>

      <div class="sidebar-user">
        <div style="margin-top: 300px">
          <h3>BatStateU Cart</h3>
          <span>All Rights Reserved | 2025</span>
        </div>
      </div>

    </div>
  </div>
  <label for="sidebar-toggle" class="overlay"></label>