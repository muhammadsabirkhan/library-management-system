<div id="sidebar-wrapper">
    <div class="sidebar-heading text-center">
        <i class="fas fa-book-open text-warning me-2"></i> LMS Portal
    </div>
    <div class="list-group list-group-flush mt-3">
        <?php 
            $current_page = basename($_SERVER['PHP_SELF']);
            $current_dir = basename(dirname($_SERVER['PHP_SELF']));
        ?>
        <a class="list-group-item nav-link <?= ($current_page == 'index.php' && $current_dir == 'library-management-system') ? 'active' : '' ?>" href="/library-management-system/index.php">
            <i class="fas fa-home"></i> Dashboard
        </a>
        <a class="list-group-item nav-link <?= ($current_dir == 'books') ? 'active' : '' ?>" href="/library-management-system/modules/books/index.php">
            <i class="fas fa-book-reader"></i> Books Catalog
        </a>
        <a class="list-group-item nav-link <?= ($current_dir == 'requests') ? 'active' : '' ?>" href="/library-management-system/modules/requests/index.php">
            <i class="fas fa-bookmark"></i> Book Requests
        </a>
        <a class="list-group-item nav-link <?= ($current_dir == 'members') ? 'active' : '' ?>" href="/library-management-system/modules/members/index.php">
            <i class="fas fa-user-graduate"></i> Members
        </a>
        <a class="list-group-item nav-link <?= ($current_page == 'issue_book.php') ? 'active' : '' ?>" href="/library-management-system/modules/issues/issue_book.php">
            <i class="fas fa-hand-holding-medical"></i> Issue Book
        </a>
        <a class="list-group-item nav-link <?= ($current_page == 'return_book.php') ? 'active' : '' ?>" href="/library-management-system/modules/issues/return_book.php">
            <i class="fas fa-undo"></i> Return Book
        </a>
        <a class="list-group-item nav-link <?= ($current_dir == 'fines') ? 'active' : '' ?>" href="/library-management-system/modules/fines/index.php">
            <i class="fas fa-file-invoice-dollar"></i> Fines Desk
        </a>
        <a class="list-group-item nav-link <?= ($current_dir == 'reports') ? 'active' : '' ?>" href="/library-management-system/modules/reports/index.php">
            <i class="fas fa-chart-pie"></i> Analytics
        </a>
    </div>
</div>

<div id="page-content-wrapper">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <button class="btn" id="sidebarToggle"><i class="fas fa-bars"></i></button>
            <div class="ms-auto dropdown">
                <a class="nav-link dropdown-toggle text-dark fw-bold" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['staff_name']) ?>&background=d97706&color=fff" class="rounded-circle me-2" width="32" height="32" alt="Avatar">
                    <?= htmlspecialchars($_SESSION['staff_name']) ?>
                </a>
                <div class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" aria-labelledby="navbarDropdown">
                    <a class="dropdown-item py-2" href="#!"><i class="fas fa-user-cog me-2 text-secondary"></i> My Profile</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item py-2 text-danger fw-bold" href="/library-management-system/modules/auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                </div>
            </div>
        </div>
    </nav>
    <div class="container-fluid p-4">