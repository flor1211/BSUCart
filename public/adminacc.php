<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BSU Cart | My Account</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/pages.css">
  <style>
    body { font-family: 'Poppins', sans-serif; background-color: #f9f9f9; }
    main { padding: 40px; }
    h2 { font-weight: 600; margin-bottom: 20px; }
    table { background: #fff; border-radius: 10px; overflow: hidden; }
    th { background-color: #b30000; color: white; text-align: center; }
    td { text-align: center; vertical-align: middle; }
    .btn-add { background-color: #b30000; color: #fff; border: none; }
    .btn-add:hover { background-color: #8b0000; }
    .btn-edit { background-color: #ffc107; color: #fff; }
    .btn-delete { background-color: #dc3545; color: #fff; }
    .search-box { margin-bottom: 15px; width: 300px; }
  </style>
</head>
<body>
  <?php include "includes/topnavbar.php" ?>
  <main class="container">

    <!-- USER ACCOUNT SECTION -->
    <h2>User Accounts</h2>
    <div class="d-flex justify-content-between align-items-center mb-3">
      <input type="text" id="searchUser" class="form-control search-box" placeholder="Search user...">
    <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="bi bi-plus-square-dotted"></i> Add User
      </button>
    </div>


    <table class="table table-bordered table-hover" id="userTable">
      <thead>
        <tr>
          <th>No.</th>
          <th>Profile (Name)</th>
          <th>SR-Code</th>
          <th>Password</th>
          <th>Phone Number</th>
          <th>Email Address</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="userBody"></tbody>
    </table>
    <nav><ul class="pagination" id="userPagination"></ul></nav>

    <hr class="my-5">

    <!-- STAFF ACCOUNT SECTION -->
    <h2>Staff Accounts</h2>
    <div class="d-flex justify-content-between align-items-center mb-3">
      <input type="text" id="searchStaff" class="form-control search-box" placeholder="Search staff...">
      <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#addStaffModal">
        <i class="bi bi-plus-square-dotted"></i> Add Staff
      </button>

    </div>

    <table class="table table-bordered table-hover" id="staffTable">
      <thead>
        <tr>
          <th>No.</th>
          <th>Profile (Name)</th>
          <th>Username</th>
          <th>Password</th>
          <th>Phone Number</th>
          <th>Email Address</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="staffBody"></tbody>
    </table>
    <nav><ul class="pagination" id="staffPagination"></ul></nav>

  </main>
  <?php include "includes/botnavbar.php" ?>
  <footer class="footer text-white mt-auto d-flex justify-content-center align-items-center" style="background:#b30000;height:50px;">
    <p class="mb-0">&copy; 2025 BSU Cart. All rights reserved.</p>
  </footer>

  <!-- ADD USER MODAL -->
  <div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-plus-square-dotted"></i>Add New User</h5></div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6"><label>Last Name</label><input type="text" id="userLast" class="form-control"></div>
            <div class="col-md-6"><label>First Name</label><input type="text" id="userFirst" class="form-control"></div>
            <div class="col-md-6"><label>SR-Code</label><input type="text" id="userCode" class="form-control"></div>
            <div class="col-md-6"><label>Password</label><input type="text" id="userPass" class="form-control"></div>
            <div class="col-md-6"><label>Email Address</label><input type="text" id="userEmail" class="form-control"></div>
            <div class="col-md-6"><label>Phone Number</label><input type="text" id="userPhone" class="form-control"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-add w-100" id="saveUserBtn">Add User</button>
        </div>
      </div>
    </div>
  </div>

  <!-- ADD STAFF MODAL -->
  <div class="modal fade" id="addStaffModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Add New Staff</h5></div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6"><label>Last Name</label><input type="text" id="staffLast" class="form-control"></div>
            <div class="col-md-6"><label>First Name</label><input type="text" id="staffFirst" class="form-control"></div>
            <div class="col-md-6"><label>Username</label><input type="text" id="staffUser" class="form-control"></div>
            <div class="col-md-6"><label>Password</label><input type="text" id="staffPass" class="form-control"></div>
            <div class="col-md-6"><label>Email Address</label><input type="text" id="staffEmail" class="form-control"></div>
            <div class="col-md-6"><label>Phone Number</label><input type="text" id="staffPhone" class="form-control"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-add w-100" id="saveStaffBtn"><i class="bi bi-plus-square-dotted"></i>Add Staff</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const rowsPerPage = 10;

    // Preloaded data (10 Users + 10 Staff)
    let users = [
      { last: "Cruz", first: "Maria", code: "2025-001", password: "maria123", email: "maria@gmail.com", phone: "09171234567" },
      { last: "Dela Cruz", first: "Juan", code: "2025-002", password: "juan123", email: "juan@gmail.com", phone: "09181234567" },
      { last: "Garcia", first: "Ana", code: "2025-003", password: "ana123", email: "ana@gmail.com", phone: "09192234567" },
      { last: "Reyes", first: "Mark", code: "2025-004", password: "mark123", email: "mark@gmail.com", phone: "09193456789" },
      { last: "Santos", first: "Liza", code: "2025-005", password: "liza123", email: "liza@gmail.com", phone: "09201234567" },
      { last: "Lopez", first: "Paulo", code: "2025-006", password: "paulo123", email: "paulo@gmail.com", phone: "09212234567" },
      { last: "Ramos", first: "Ella", code: "2025-007", password: "ella123", email: "ella@gmail.com", phone: "09223344556" },
      { last: "Villanueva", first: "John", code: "2025-008", password: "john123", email: "john@gmail.com", phone: "09234455667" },
      { last: "Torres", first: "Bea", code: "2025-009", password: "bea123", email: "bea@gmail.com", phone: "09245566778" },
      { last: "Gonzales", first: "Kyle", code: "2025-010", password: "kyle123", email: "kyle@gmail.com", phone: "09256677889" },
      { last: "Gonzales", first: "Kyle", code: "2025-010", password: "kyle123", email: "kyle@gmail.com", phone: "09256677889" }
    ];

    let staff = [
      { last: "Perez", first: "Mika", username: "mika_admin", password: "mika123", email: "mika@bsu.edu", phone: "09172345678" },
      { last: "Rivera", first: "Josh", username: "josh_admin", password: "josh123", email: "josh@bsu.edu", phone: "09183456789" },
      { last: "Tan", first: "Rica", username: "rica_admin", password: "rica123", email: "rica@bsu.edu", phone: "09194567890" },
      { last: "Lim", first: "Nathan", username: "nate_admin", password: "nate123", email: "nathan@bsu.edu", phone: "09205678901" },
      { last: "Castro", first: "Ivy", username: "ivy_admin", password: "ivy123", email: "ivy@bsu.edu", phone: "09216789012" },
      { last: "Yap", first: "Leo", username: "leo_admin", password: "leo123", email: "leo@bsu.edu", phone: "09227890123" },
      { last: "Sy", first: "Clara", username: "clara_admin", password: "clara123", email: "clara@bsu.edu", phone: "09238901234" },
      { last: "Ong", first: "Jake", username: "jake_admin", password: "jake123", email: "jake@bsu.edu", phone: "09249012345" },
      { last: "Bautista", first: "Noel", username: "noel_admin", password: "noel123", email: "noel@bsu.edu", phone: "09250123456" },
      { last: "Manalo", first: "Tina", username: "tina_admin", password: "tina123", email: "tina@bsu.edu", phone: "09261234567" },
      { last: "Manalo", first: "Tina", username: "tina_admin", password: "tina123", email: "tina@bsu.edu", phone: "09261234567" }
    ];

    function renderTable(data, tbodyId, page, type) {
      const tbody = document.getElementById(tbodyId);
      tbody.innerHTML = "";
      const start = (page - 1) * rowsPerPage;
      const paginatedData = data.slice(start, start + rowsPerPage);
      paginatedData.forEach((item, i) => {
        tbody.innerHTML += `
          <tr>
            <td>${start + i + 1}</td>
            <td>${item.first} ${item.last}</td>
            <td>${type === "user" ? item.code : item.username}</td>
            <td>${item.password}</td>
            <td>${item.phone}</td>
            <td>${item.email}</td>
            <td>
              <button class="btn btn-sm btn-edit me-2"><i class="bi bi-pencil"></i></button>
              <button class="btn btn-sm btn-delete" onclick="deleteRow('${type}', ${start + i})"><i class="bi bi-trash"></i></button>
            </td>
          </tr>`;
      });
      renderPagination(data, type, page);
    }

    function renderPagination(data, type, currentPage) {
  const totalPages = Math.ceil(data.length / rowsPerPage);
  const pagination = document.getElementById(type === "user" ? "userPagination" : "staffPagination");
  pagination.innerHTML = "";

  // Previous button
  pagination.innerHTML += `
    <li class="page-item ${currentPage === 1 ? "disabled" : ""}">
      <a class="page-link" href="#" onclick="if(${currentPage} > 1) renderTable(${type === "user" ? "users" : "staff"}, '${type}Body', ${currentPage - 1}, '${type}')">Previous</a>
    </li>`;

  // Page numbers
  for (let i = 1; i <= totalPages; i++) {
    pagination.innerHTML += `
      <li class="page-item ${i === currentPage ? "active" : ""}">
        <a class="page-link" href="#" onclick="renderTable(${type === "user" ? "users" : "staff"}, '${type}Body', ${i}, '${type}')">${i}</a>
      </li>`;
  }

  // Next button
  pagination.innerHTML += `
    <li class="page-item ${currentPage === totalPages ? "disabled" : ""}">
      <a class="page-link" href="#" onclick="if(${currentPage} < ${totalPages}) renderTable(${type === "user" ? "users" : "staff"}, '${type}Body', ${currentPage + 1}, '${type}')">Next</a>
    </li>`;
}


    // Add user/staff functions
    document.getElementById("saveUserBtn").addEventListener("click", () => {
      const newUser = {
        last: userLast.value,
        first: userFirst.value,
        code: userCode.value,
        password: userPass.value,
        email: userEmail.value,
        phone: userPhone.value
      };
      users.push(newUser);
      renderTable(users, "userBody", 1, "user");
      bootstrap.Modal.getInstance(document.getElementById("addUserModal")).hide();
    });

    document.getElementById("saveStaffBtn").addEventListener("click", () => {
      const newStaff = {
        last: staffLast.value,
        first: staffFirst.value,
        username: staffUser.value,
        password: staffPass.value,
        email: staffEmail.value,
        phone: staffPhone.value
      };
      staff.push(newStaff);
      renderTable(staff, "staffBody", 1, "staff");
      bootstrap.Modal.getInstance(document.getElementById("addStaffModal")).hide();
    });

    function deleteRow(type, index) {
      if (type === "user") users.splice(index, 1);
      else staff.splice(index, 1);
      renderTable(type === "user" ? users : staff, `${type}Body`, 1, type);
    }

    document.getElementById("searchUser").addEventListener("input", e => {
      const term = e.target.value.toLowerCase();
      const filtered = users.filter(u => (u.first + " " + u.last + u.code + u.email).toLowerCase().includes(term));
      renderTable(filtered, "userBody", 1, "user");
    });
    document.getElementById("searchStaff").addEventListener("input", e => {
      const term = e.target.value.toLowerCase();
      const filtered = staff.filter(s => (s.first + " " + s.last + s.username + s.email).toLowerCase().includes(term));
      renderTable(filtered, "staffBody", 1, "staff");
    });

    // Initialize with preloaded data
    renderTable(users, "userBody", 1, "user");
    renderTable(staff, "staffBody", 1, "staff");
  </script>
</body>
</html>
