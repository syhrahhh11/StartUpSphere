<!-- ==========================================================
     Founder Sidebar
     This sidebar is used by all Founder pages.
========================================================== -->

<aside class="sidebar" id="sidebar">

    <!-- Profile Card -->
    <div class="sidebar-profile">

        <?php

        $profileImage = session()->get('profile_picture');

        if (empty($profileImage)) {

            $profileImage = 'default-user.png';

        }

        ?>

        <img
            src="<?= base_url('uploads/profile/' . $profileImage) ?>"
            class="profile-image"
            alt="Profile Picture">

        <h4>
            <?= strtoupper(session()->get('fullname')) ?>
        </h4>

        <span>
            Founder
        </span>

    </div>


    <!-- Navigation -->
    <ul class="sidebar-menu">

        <li>

            <a href="<?= base_url('founder') ?>">

                <i class="bi bi-grid-fill"></i>

                Dashboard

            </a>

        </li>

        <li>

            <a href="<?= base_url('startups') ?>">

                <i class="bi bi-rocket-takeoff-fill"></i>

                My Startups

            </a>

        </li>

        <li>

            <a href="<?= base_url('mentor-request') ?>" class="nav-link">

                <i class="bi bi-people-fill"></i>

                Request Mentor

            </a>

        </li>

        <li>

            <a href="<?= base_url('mentor-marketplace') ?>">

                <i class="bi bi-person-workspace"></i>

                Mentor Marketplace

            </a>

        </li>

        <li>

            <a href="<?= base_url('feedback') ?>">

                <i class="bi bi-chat-heart-fill"></i>

                Feedback

            </a>

        </li>

    </ul>


    <!-- Logout Button (Always Bottom) -->
    <div class="logout-section">

        <a
            href="<?= base_url('logout') ?>"
            class="btn btn-danger w-100">

            <i class="bi bi-box-arrow-right"></i>

            Logout

        </a>

    </div>

</aside>