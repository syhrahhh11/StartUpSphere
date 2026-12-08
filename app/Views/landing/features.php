<?= $this->include('layouts/header') ?>

<style>
    body { background: #FDF4FF; }
</style>


<section class="page-banner">

    <div class="container text-center">

        <h1>Platform Features</h1>

        <p>
            Powerful tools to support student entrepreneurship.
        </p>

    </div>

</section>

<section class="py-5">

    <div class="container">

        <div class="row g-4">

            <div class="col-md-4">

                <div class="card p-4 h-100">

                    <h4>🚀 Startup Submission</h4>

                    <p>
                        Allow founders to create and manage startup projects, including business descriptions, categories and progress updates.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card p-4 h-100">

                    <h4>👨‍🏫 Mentor Matching</h4>

                    <p>
                        Connect student founders with experienced mentors based on startup category and expertise.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card p-4 h-100">

                    <h4>👥 Team Recruitment</h4>

                    <p>
                        Help startup founders recruit talented students from different disciplines to form effective startup teams.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card p-4 h-100">

                    <h4>⭐ Feedback & Rating</h4>

                    <p>
                        Enable mentors to provide constructive feedback and evaluate startup potential.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card p-4 h-100">

                    <h4>📊 Dashboard Analytics</h4>

                    <p>
                        Generate reports and visual insights on startup performance, user activity and mentor engagement.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card p-4 h-100">

                    <h4>🔒 Secure User Roles</h4>

                    <p>
                        Separate access for Admin, Founder and Mentor users.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="bg-light py-5">

    <div class="container">

        <h2 class="text-center mb-5">
            User Roles
        </h2>

        <div class="row">

            <div class="col-md-4">

                <div class="card p-4 h-100">

                    <h3>Admin</h3>

                    <ul>
                        <li>Manage Users</li>
                        <li>Approve Startups</li>
                        <li>Manage Mentors</li>
                        <li>View Reports</li>
                    </ul>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card p-4 h-100">

                    <h3>Founder</h3>

                    <ul>
                        <li>Create Startup</li>
                        <li>Request Mentor</li>
                        <li>Manage Team</li>
                        <li>Track Progress</li>
                    </ul>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card p-4 h-100">

                    <h3>Mentor</h3>

                    <ul>
                        <li>Review Startups</li>
                        <li>Provide Feedback</li>
                        <li>Rate Ideas</li>
                        <li>Support Founders</li>
                    </ul>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="py-5">

    <div class="container">

        <h2 class="text-center mb-5">
            System Modules Gallery
        </h2>

        <div class="row">

            <div class="col-md-4 mb-4">

                <div class="card shadow">

                    <img
                        src="<?= base_url('assets/images/logos/boy.png') ?>"
                        class="card-img-top"
                        alt="Admin">

                    <div class="card-body">

                        <h5>
                            Admin Dashboard
                        </h5>

                        <p>
                            Manage users, startups, reports and system activities.
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-4 mb-4">

                <div class="card shadow">

                    <img
                        src="<?= base_url('assets/images/logos/woman.png') ?>"
                        class="card-img-top"
                        alt="Founder">

                    <div class="card-body">

                        <h5>
                            Founder Dashboard
                        </h5>

                        <p>
                            Manage startup projects and mentor requests.
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-4 mb-4">

                <div class="card shadow">

                    <img
                        src="<?= base_url('assets/images/logos/user.png') ?>"
                        class="card-img-top"
                        alt="Mentor">

                    <div class="card-body">

                        <h5>
                            Mentor Dashboard
                        </h5>

                        <p>
                            Review startups and provide mentorship feedback.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<?= $this->include('layouts/footer') ?>