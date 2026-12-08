<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>StartUpSphere</title>

<link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">

<link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

</head>

<body class="dashboard-body">

<!-- ================= HEADER ================= -->

<header class="top-header">

    <!-- LEFT -->

    <div class="header-left">

        <button
            class="menu-btn"
            id="menu-toggle">

            <i class="bi bi-list"></i>

        </button>

        <a
            href="<?= base_url(session()->get('role')) ?>"
            class="logo-title">

            <img
                src="<?= base_url('assets/images/logos/logo.png') ?>"
                class="logo-img">

            <div>

                <h5 class="mb-0 fw-bold">

                    StartUpSphere

                </h5>

            </div>

        </a>

    </div>

    <!-- RIGHT -->

    <div class="header-right">

        <!-- Notification -->

        <?php

        $notificationModel = new \App\Models\NotificationModel();

        $unread = $notificationModel

            ->where('user_id', session()->get('id'))

            ->where('is_read',0)

            ->countAllResults();

        ?>

        <a href="<?= base_url('notifications') ?>" class="position-relative">

            <i class="bi bi-bell fs-4"></i>

            <?php if($unread>0): ?>

            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">

                <?= $unread ?>

            </span>

            <?php endif; ?>

        </a>

        <!-- Profile -->

        <?php

        $profileImage = session()->get('profile_picture');

        if(empty($profileImage))
        {
            $profileImage = 'default-user.png';
        }

        ?>

        <div class="dropdown">

            <button
                class="profile-dropdown"
                data-bs-toggle="dropdown">

                <img

                    src="<?= base_url('uploads/profile/'.$profileImage) ?>"

                    class="profile-image">

                <div class="text-start ms-2">

                    <strong>

                        <?= session()->get('fullname') ?>

                    </strong>

                    <br>

                    <small class="text-muted">

                        <?= ucfirst(session()->get('role')) ?>

                    </small>

                </div>

                <i class="bi bi-chevron-down ms-2"></i>

            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow rounded-4">

                <li>

                    <a
                        class="dropdown-item"

                        href="<?= base_url('profile') ?>">

                        <i class="bi bi-person-circle me-2"></i>

                        My Profile

                    </a>

                </li>

                <li><hr class="dropdown-divider"></li>

                <li>

                    <a
                        class="dropdown-item text-danger"

                        href="<?= base_url('logout') ?>">

                        <i class="bi bi-box-arrow-right me-2"></i>

                        Logout

                    </a>

                </li>

            </ul>

        </div>

    </div>

</header>

<!-- ================= DASHBOARD ================= -->

<div class="dashboard-wrapper">

<?php

$role = session()->get('role');

switch($role){

    case 'admin':
        echo view('layouts/sidebar_admin');
        break;

    case 'mentor':
        echo view('layouts/sidebar_mentor');
        break;

    default:
        echo view('layouts/sidebar_founder');
}

?>

<main class="main-content">