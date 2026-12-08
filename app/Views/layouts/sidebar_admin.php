<!-- ==========================================
ADMIN SIDEBAR
========================================== -->

<aside class="sidebar" id="sidebar">

    <div class="sidebar-profile">

        <?php if(session()->get('profile_picture')): ?>

            <img
                src="<?= base_url('uploads/profile/'.session()->get('profile_picture')) ?>"
                class="profile-image"
                alt="Admin">

        <?php else: ?>

            <img
                src="<?= base_url('assets/images/default-user.png') ?>"
                class="profile-image"
                alt="Admin">

        <?php endif; ?>

        <h4>

            <?= esc(strtoupper(session()->get('fullname'))) ?>

        </h4>

        <span>

            Administrator

        </span>

    </div>

    <ul class="sidebar-menu">

        <li>

            <a href="<?= base_url('admin') ?>">

                <i class="bi bi-speedometer2"></i>

                Dashboard

            </a>

        </li>

        <li>

            <a href="<?= base_url('users') ?>">

                <i class="bi bi-people-fill"></i>

                User Management

            </a>

        </li>

        <li>

            <a href="<?= base_url('admin/startups') ?>">

                <i class="bi bi-rocket-takeoff-fill"></i>

                Startup Management

            </a>

        </li>

        <li>

            <a href="<?= base_url('admin/consultations') ?>">

                <i class="bi bi-person-workspace"></i>

                Consultation Monitoring

            </a>

        </li>

        <li>

            <a href="<?= base_url('feedback') ?>">

                <i class="bi bi-chat-heart-fill"></i>

                Feedback

            </a>

        </li>

        <li>

            <a href="<?= base_url('notifications') ?>">

                <i class="bi bi-bell-fill"></i>

                Notifications

            </a>

        </li>

        <li>

            <a href="<?= base_url('reports') ?>">

                <i class="bi bi-bar-chart-fill"></i>

                Reports

            </a>

        </li>

    </ul>

    <div class="logout-section">

        <a
            href="<?= base_url('logout') ?>"
            class="btn btn-danger w-100">

            <i class="bi bi-box-arrow-right"></i>

            Logout

        </a>

    </div>

</aside>