  <input type="checkbox" id="sidebar-toggle">

  <div class="sidebar">
    <div class="sidebar-brand">
      <!-- <div class="brand-flex">
        <img src="/bsucart/public/assets/images/rgo-logo.jpg" width="40px" alt="">
        
        <div class="brand-icons">
          <span class="las la-bell"></span>
          <span class="las la-user-circle"></span>
        </div>
      </div> -->
    </div>

    <div class="sidebar-main">
      <div class="sidebar-user">
        <img src="/bsucart/public/assets/images/rgo-logo.jpg" alt="">
        <div class="mt-3">
          <h3><?= $_SESSION['user_fullname'] ?></h3>
          <span><?= $_SESSION['user_email'] ?></span>
        </div>
      </div>

      <div class="sidebar-menu">
        <div class="menu-head">
          <span>Dashboard</span>
        </div>
        <ul>
          <li>
            <a href="/bsucart/public/admin/dashboard.php">
              <span class="las la-chart-pie"></span>
              Dashbaord
            </a>
          </li>
        </ul>
        <div class="menu-head">
          <span>ORDERS</span>
        </div>
        <ul>
          <li>
            <a href="/bsucart/public/admin/orders.php">
              <span class="las la-shopping-cart"></span>
              All Orders
            </a>
          </li>
          <li>
            <a href="/bsucart/public/admin/transactions.php">
              <span class="las la-shopping-cart"></span>
              Transactions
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
            <a href="/bsucart/public/admin/products.php">
              <span class="las la-calendar"></span>
              All Products
            </a>
          </li>
          <li>
            <a href="/bsucart/public/admin/productVariations.php">
              <span class="las la-calendar"></span>
              All Variations
            </a>
          </li>
          <li>
            <a href="/bsucart/public/admin/categories.php">
              <span class="las la-users"></span>
              All Categories
            </a>
          </li>
        </ul>
        <div class="menu-head">
          <span>ACCOUNTS</span>
        </div>
        <ul>
          <li>
            <a href="/bsucart/public/admin/students.php">
              <span class="las la-calendar"></span>
              Students
            </a>
          </li>
          <li>
            <a href="/bsucart/public/admin/staff.php">
              <span class="las la-users"></span>
              Staff
            </a>
          </li>
        </ul>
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
        <div class="menu-head">
          <span>REPORTS</span>
        </div>
        <ul>
          <!-- <li>
            <a href="/bsucart/public/admin/reports.php">
              <span class="las la-shopping-cart"></span>
              Reports
            </a>
          </li> -->
          <li>
            <a href="/bsucart/public/admin/inventoryreport.php">
              <span class="las la-shopping-cart"></span>
              Inventory Flow
            </a>
          </li>
          <li>
            <a href="/bsucart/public/admin/cashflow.php">
              <span class="las la-shopping-cart"></span>
              Cash Flow
            </a>
          </li>
          <li>
            <a href="/bsucart/public/admin/logs.php">
              <span class="las la-shopping-cart"></span>
              Logs
            </a>
          </li>
        </ul>
      </div>

      <div class="sidebar-user footer">
        <div style="margin-top: 10px">
          <h3>BatStateU Cart</h3>
          <span>All Rights Reserved | 2025
        </div>
      </div>

    </div>
  </div>
  <label for="sidebar-toggle" class="overlay"></label>