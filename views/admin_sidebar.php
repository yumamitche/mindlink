<!-- Sidebar -->
<nav class="sidebar">
    <div class="sidebar-header">
        <a href="../index.php" class="sidebar-brand">
            <i class="bi bi-shield-check me-2"></i>MindLink Admin
        </a>
    </div>
    <ul class="sidebar-menu">
        <li class="sidebar-menu-item">
            <a href="admin_dashboard.php" class="sidebar-menu-link <?php echo basename($_SERVER['PHP_SELF']) === 'admin_dashboard.php' ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="admin_clients.php" class="sidebar-menu-link <?php echo basename($_SERVER['PHP_SELF']) === 'admin_clients.php' ? 'active' : ''; ?>">
                <i class="bi bi-people"></i>
                <span>Clients</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="admin_counselors.php" class="sidebar-menu-link <?php echo basename($_SERVER['PHP_SELF']) === 'admin_counselors.php' ? 'active' : ''; ?>">
                <i class="bi bi-briefcase"></i>
                <span>Counselors</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="admin_institutions.php" class="sidebar-menu-link <?php echo basename($_SERVER['PHP_SELF']) === 'admin_institutions.php' ? 'active' : ''; ?>">
                <i class="bi bi-building"></i>
                <span>Institutions</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="admin_appointments.php" class="sidebar-menu-link <?php echo basename($_SERVER['PHP_SELF']) === 'admin_appointments.php' ? 'active' : ''; ?>">
                <i class="bi bi-calendar-check"></i>
                <span>Appointments</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="admin_subsidies.php" class="sidebar-menu-link <?php echo basename($_SERVER['PHP_SELF']) === 'admin_subsidies.php' ? 'active' : ''; ?>">
                <i class="bi bi-cash-stack"></i>
                <span>Subsidy Applications</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="admin_logs.php" class="sidebar-menu-link <?php echo basename($_SERVER['PHP_SELF']) === 'admin_logs.php' ? 'active' : ''; ?>">
                <i class="bi bi-journal-text"></i>
                <span>Activity Logs</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="admin_reports.php" class="sidebar-menu-link <?php echo basename($_SERVER['PHP_SELF']) === 'admin_reports.php' ? 'active' : ''; ?>">
                <i class="bi bi-graph-up"></i>
                <span>Reports & Analytics</span>
            </a>
        </li>
        <li class="sidebar-menu-item" style="margin-top: auto; border-top: 1px solid rgba(255,255,255,0.1);">
            <a href="#" onclick="confirmLogout(); return false;" class="sidebar-menu-link">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>
</nav>

<script>
function confirmLogout() {
    Swal.fire({
        title: 'Logout?',
        text: 'Are you sure you want to logout?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, logout',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '../php/logout.php';
        }
    });
}
</script>

