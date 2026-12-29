<?php
declare(strict_types=1);
?>
<header class="navbar navbar-expand navbar-dark bg-dark">
    <div class="container-fluid px-3">
        <a class="navbar-brand fw-semibold" href="index.php?page=dashboard">
            MyShop Admin
        </a>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle"
                   href="#"
                   role="button"
                   data-bs-toggle="dropdown"
                   aria-expanded="false">
                    Admin
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li>
                        <a class="dropdown-item" href="index.php?page=dashboard">Tổng quan</a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="../index.php">Xem trang khách</a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger" href="index.php?page=user">Quản lý người dùng</a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</header>