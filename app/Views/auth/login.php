<?php helper('cookie'); ?>
<?= $this->include('layouts/header') ?>

<div class="container-fluid min-vh-100">

<div class="row min-vh-100">

    <!-- LEFT SIDE -->

    <div class="col-lg-7 d-none d-lg-flex align-items-center justify-content-center login-left">

        <div class="text-center text-white">

            <img
                src="<?= base_url('assets/images/logos/logo.png') ?>"
                width="140"
                class="mb-4">

            <h1 class="fw-bold display-4">

                StartUpSphere

            </h1>

            <p class="lead mt-3">

                Connect Startups with Professional Mentors

            </p>

            <p>

                Grow faster. Learn smarter. Build stronger.

            </p>

        </div>

    </div>

    <!-- RIGHT SIDE -->

    <div class="col-lg-5 d-flex align-items-center justify-content-center">

        <div class="login-card shadow-lg">

            <div class="text-center mb-4">

                <img
                    src="<?= base_url('assets/images/logos/logo.png') ?>"
                    width="80">

                <h2 class="fw-bold mt-3">

                    Welcome Back 👋

                </h2>

                <p class="text-muted">

                    Sign in to continue to StartUpSphere

                </p>

            </div>

            <?php if(session()->getFlashdata('error')): ?>

            <div class="alert alert-danger">

                <?= session()->getFlashdata('error') ?>

            </div>

            <?php endif; ?>

            <?php if(session()->getFlashdata('success')): ?>

            <div class="alert alert-success">

                <?= session()->getFlashdata('success') ?>

            </div>

            <?php endif; ?>

            <form action="<?= base_url('authenticate') ?>" method="post">

                <div class="mb-3">
                    <label>Email Address</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter your email"
                        value="<?= get_cookie('remember_email') ?? '' ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label>Password</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required>
                </div>

                <!-- Remember Me -->
                <div class="form-check mb-4">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="remember"
                        id="remember"
                        <?= get_cookie('remember_email') ? 'checked' : '' ?>>

                    <label class="form-check-label" for="remember">
                        Remember Me
                    </label>
                </div>

                <button class="btn btn-primary w-100 py-3">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Login
                </button>

            </form>

            <hr>

            <div class="text-center">

                Don't have an account?

                <a href="<?= base_url('register') ?>">

                    Register Here

                </a>

            </div>

        </div>

    </div>

</div>

</div>

<?= $this->include('layouts/footer') ?>