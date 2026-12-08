<!-- ==========================================================
     Mentor Sidebar
========================================================== -->

<aside class="sidebar" id="sidebar">

    <div class="sidebar-profile">

        <?php if(!empty(session()->get('profile_picture'))): ?>

            <img
                src="<?= base_url('uploads/profile/'.session()->get('profile_picture')) ?>"
                class="profile-image"
                alt="Profile Picture">

        <?php else: ?>

            <img
                src="<?= base_url('assets/images/default-user.png') ?>"
                class="profile-image"
                alt="Default Profile">

        <?php endif; ?>

        <h4>

            <?= esc(session()->get('fullname')) ?>

        </h4>

        <span>

            Mentor

        </span>

    </div>

    <ul class="sidebar-menu">

        <li>

            <a href="<?= base_url('mentor') ?>">

                <i class="bi bi-grid-fill"></i>

                Dashboard

            </a>

        </li>

            <a href="<?= base_url('mentor/consultations') ?>">

                <i class="bi bi-calendar-check-fill"></i>

                My Consultations

            </a>

        </li>

        <li class="<?= service('uri')->getSegment(2)=='requests' ? 'active' : '' ?>">

            <a href="<?= base_url('mentor/requests') ?>">

                <i class="bi bi-person-check-fill"></i>

                Consultation Requests

            </a>

        </li>

        <li>

            <a href="<?= base_url('mentor/pricing') ?>">

                <i class="bi bi-person-badge-fill"></i>

                Mentor Profile

            </a>

        </li>

        <li>

            <a href="<?= base_url('mentor/packages') ?>">

                <i class="bi bi-box-seam"></i>

                Consultation Packages

            </a>

        </li>

        <li>

            <a href="<?= base_url('mentor/earnings') ?>">

                <i class="bi bi-wallet2"></i>

                Earnings

            </a>

        </li>

        <li>

            <a href="<?= base_url('feedback') ?>">

                <i class="bi bi-chat-heart-fill"></i>

                Feedback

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