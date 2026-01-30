<?php
$getHal = sani($_GET['hal'] ?? 'dashboard');

// Get user role access from index.php
$userRoleAccess = [];
if (isset($_SESSION['admin']['role_id']) && !empty($_SESSION['admin']['role_id'])) {
    $roleResult = querySecure($con, "SELECT role_akses FROM roles WHERE id = ?", [$_SESSION['admin']['role_id']], 's');
    if ($roleResult && mysqli_num_rows($roleResult) > 0) {
        $roleData = mysqli_fetch_assoc($roleResult);
        $userRoleAccess = $roleData['role_akses'];
    }
}
?>
<div id="sidebar" class="active">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header">
            <div class="d-flex justify-content-between">
                <div class="logo">
                    <h4>Presences Camera</h4>
                    <!-- <a href="index.html"><img src="assets/images/logo/logo.png" alt="Logo" srcset=""></a> -->
                </div>
                <div class="toggler">
                    <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                </div>
            </div>
        </div>
        <div class="sidebar-menu">
            <ul class="menu">
                <li class="sidebar-title">Menu</li>

                <?php
                $sidebarPage = "dashboard";
                ?>
                <li class="sidebar-item <?= ($getHal == $sidebarPage) ? "active" : "" ?>">
                    <a href="?hal=<?php echo $sidebarPage; ?>" class='sidebar-link'>
                        <i class="bi bi-speedometer"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-title">Users</li>
                <!-- Example New Menu in Side Bar -->
                <?php
                $sidebarPage = "users_role-management";
                if (hasMenuAccess($sidebarPage, $userRoleAccess)):
                ?>
                    <li class="sidebar-item <?= ($getHal == $sidebarPage) ? "active" : "" ?>">
                        <a href="?hal=<?php echo $sidebarPage; ?>" class='sidebar-link'>
                            <i class="bi bi-file-ruled"></i>
                            <span>Roles</span>
                        </a>
                    </li>
                <?php endif; ?>
                <?php
                $sidebarPage = "users_user-management";
                if (hasMenuAccess($sidebarPage, $userRoleAccess)):
                ?>
                    <li class="sidebar-item <?= ($getHal == $sidebarPage) ? "active" : "" ?>">
                        <a href="?hal=<?php echo $sidebarPage; ?>" class='sidebar-link'>
                            <i class="bi bi-people-fill"></i>
                            <span>Users</span>
                        </a>
                    </li>
                <?php endif; ?>

                <li class="sidebar-title">Office</li>
                <!-- End Example New Menu in Side Bar -->
                <?php
                $sidebarPage = "offices_office-management";
                if (hasMenuAccess($sidebarPage, $userRoleAccess)):
                ?>
                    <li class="sidebar-item <?= ($getHal == $sidebarPage) ? "active" : "" ?>">
                        <a href="?hal=<?php echo $sidebarPage; ?>" class='sidebar-link'>
                            <i class="bi bi-building"></i>
                            <span>Offices</span>
                        </a>
                    </li>
                <?php endif; ?>
                <?php
                $sidebarPage = "offices_approval-flows";
                if (hasMenuAccess($sidebarPage, $userRoleAccess)):
                ?>
                    <li class="sidebar-item <?= ($getHal == $sidebarPage) ? "active" : "" ?>">
                        <a href="?hal=<?php echo $sidebarPage; ?>" class='sidebar-link'>
                            <i class="bi bi-bezier2"></i>
                            <span>Approval Flows</span>
                        </a>
                    </li>
                <?php endif; ?>
                <?php
                $sidebarPage = "offices_approval-flow-detail";
                if (hasMenuAccess($sidebarPage, $userRoleAccess)):
                ?>
                    <li class="sidebar-item d-none <?= ($getHal == $sidebarPage) ? "active" : "" ?>">
                        <a href="?hal=<?php echo $sidebarPage; ?>" class='sidebar-link'>
                            <i class="bi bi-building"></i>
                            <span>Approval Flows Detail</span>
                        </a>
                    </li>
                <?php endif; ?>
                <?php
                $sidebarPage = "offices_working-time-management";
                if (hasMenuAccess($sidebarPage, $userRoleAccess)):
                ?>
                    <li class="sidebar-item <?= ($getHal == $sidebarPage) ? "active" : "" ?>">
                        <a href="?hal=<?php echo $sidebarPage; ?>" class='sidebar-link'>
                            <i class="bi bi-clock-history"></i>
                            <span>Working Times</span>
                        </a>
                    </li>
                <?php endif; ?>

                <li class="sidebar-title">Presences</li>
                <?php
                $sidebarPage = "users_presences";
                if (hasMenuAccess($sidebarPage, $userRoleAccess)):
                ?>
                    <li class="sidebar-item <?= ($getHal == $sidebarPage) ? "active" : "" ?>">
                        <a href="?hal=<?php echo $sidebarPage; ?>" class='sidebar-link'>
                            <i class="bi bi-person-fill-check"></i>
                            <span>Employee Presences</span>
                        </a>
                    </li>
                <?php endif; ?>
                <?php
                $sidebarPage = "users_presences-history";
                if (hasMenuAccess($sidebarPage, $userRoleAccess)):
                ?>
                    <li class="sidebar-item <?= ($getHal == $sidebarPage) ? "active" : "" ?>">
                        <a href="?hal=<?php echo $sidebarPage; ?>" class='sidebar-link'>
                            <i class="bi bi-person-vcard"></i>
                            <span>Presences History Pusat</span>
                        </a>
                    </li>
                <?php endif; ?>
                <?php
                $sidebarPage = "users_presences-history-office";
                if (hasMenuAccess($sidebarPage, $userRoleAccess)):
                ?>
                    <li class="sidebar-item <?= ($getHal == $sidebarPage) ? "active" : "" ?>">
                        <a href="?hal=<?php echo $sidebarPage; ?>" class='sidebar-link'>
                            <i class="bi bi-person-vcard"></i>
                            <span>Presences History Office</span>
                        </a>
                    </li>
                <?php endif; ?>

                <li class="sidebar-title">Permissions</li>
                <?php
                $sidebarPage = "users_permission-list";
                if (hasMenuAccess($sidebarPage, $userRoleAccess)):
                ?>
                    <li class="sidebar-item <?= ($getHal == $sidebarPage) ? "active" : "" ?>">
                        <a href="?hal=<?php echo $sidebarPage; ?>" class='sidebar-link'>
                            <i class="bi bi-card-checklist"></i>
                            <span>Permissions List</span>
                        </a>
                    </li>
                <?php endif; ?>
                <?php
                $sidebarPage = "users_permission-list-office";
                if (hasMenuAccess($sidebarPage, $userRoleAccess)):
                ?>
                    <li class="sidebar-item <?= ($getHal == $sidebarPage) ? "active" : "" ?>">
                        <a href="?hal=<?php echo $sidebarPage; ?>" class='sidebar-link'>
                            <i class="bi bi-card-checklist"></i>
                            <span>Permissions List Office</span>
                        </a>
                    </li>
                <?php endif; ?>
                <?php
                $sidebarPage = "users_leave-permission";
                if (hasMenuAccess($sidebarPage, $userRoleAccess)):
                ?>
                    <li class="sidebar-item <?= ($getHal == $sidebarPage) ? "active" : "" ?>">
                        <a href="?hal=<?php echo $sidebarPage; ?>" class='sidebar-link'>
                            <i class="bi bi-card-checklist"></i>
                            <span>Leave Permissions</span>
                        </a>
                    </li>
                <?php endif; ?>

                <?php
                $sidebarPage = "crud-generate";
                if (hasMenuAccess($sidebarPage, $userRoleAccess)):
                ?>
                    <li class="sidebar-title">CRUD</li>
                    <li class="sidebar-item <?= ($getHal == $sidebarPage) ? "active" : "" ?>">
                        <a href="?hal=<?php echo $sidebarPage; ?>" class='sidebar-link'>
                            <i class="bi bi-people-fill"></i>
                            <span>Generate CRUD</span>
                        </a>
                    </li>
                <?php endif; ?>



                <li class="sidebar-title">Account</li>
                <li class="sidebar-item">
                    <a href="actions/logout.php" class='sidebar-link' onclick="return handleLogout(event)">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </a>
                </li>
                <!-- End Example New Menu in Side Bar -->
            </ul>
        </div>
        <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
    </div>
</div>

<!-- Sidebar Overlay untuk Mobile -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<style>
    /* Overlay untuk mobile - block interaksi dengan halaman */
    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 9;
        transition: opacity 0.3s ease;
    }

    /* Show overlay ketika sidebar active di mobile */
    @media screen and (max-width: 1199px) {
        #sidebar.active~.sidebar-overlay {
            display: block;
        }
    }
</style>

<script>
    function handleLogout(event) {
        if (confirm('Are you sure you want to logout?')) {
            // Hapus data dari localStorage
            localStorage.removeItem('remember_email');
            localStorage.removeItem('remember_password');
            return true;
        } else {
            event.preventDefault();
            return false;
        }
    }

    // Handle overlay click untuk close sidebar di mobile
    document.addEventListener('DOMContentLoaded', function() {
        const overlay = document.getElementById('sidebarOverlay');
        const sidebar = document.getElementById('sidebar');

        if (overlay) {
            overlay.addEventListener('click', function() {
                // Close sidebar
                sidebar.classList.remove('active');
            });
        }

        // Close sidebar ketika menu diklik di mobile
        const menuLinks = document.querySelectorAll('.sidebar-link');
        menuLinks.forEach(function(link) {
            link.addEventListener('click', function() {
                // Hanya close di mobile (screen < 1200px)
                if (window.innerWidth < 1200) {
                    setTimeout(function() {
                        sidebar.classList.remove('active');
                    }, 100);
                }
            });
        });
    });
</script>