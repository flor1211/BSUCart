<header class="d-flex justify-content-between align-items-center p-2 border-bottom bg-light">
    <!-- Left: Sidebar toggle -->
    <div class="menu-toggle d-flex align-items-center">
        <label for="sidebar-toggle" class="mb-0">
            <i class="bi bi-list fs-4"></i>
        </label>
    </div>

    <!-- Center: Clock -->
    <div class="text-center flex-grow-1">
        <span class="fw-semibold" id="working-time">
           ---------- | --:--:-- -- 
        </span>
    </div>

    <!-- Right: Profile + Logout -->
    <div class="d-flex align-items-center gap-3 me-3">
        <!-- Profile -->
        <div class="d-flex align-items-center gap-2">
            <img src="/bsucart/public/assets/images/admin/jpcslogo.png" 
                class="rounded-circle border border-secondary" 
                width="35" height="35" alt="Profile">
            <span class="fw-semibold"><?= htmlspecialchars($_SESSION['user_fullname'])?></span>
        </div>

        <!-- Logout -->
        <a href="/bsucart/api/auth/logout.php" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</header>
<script>
    function updateClock() {
        const now = new Date();

        // TIME
        let h = now.getHours();
        let m = now.getMinutes();
        let s = now.getSeconds();
        let ampm = h >= 12 ? "PM" : "AM";

        h = h % 12 || 12;
        m = String(m).padStart(2, "0");
        s = String(s).padStart(2, "0");

        const timeString = `${h}:${m}:${s} ${ampm}`;

        // DATE
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        const dateString = now.toLocaleDateString('en-US', options);

        // FINAL
        document.getElementById("working-time").textContent =
            `${dateString} | ${timeString}`;
    }

    setInterval(updateClock, 1000);
    updateClock();
</script>
