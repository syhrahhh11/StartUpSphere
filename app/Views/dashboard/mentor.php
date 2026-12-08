<?= $this->include('layouts/dashboard_header') ?>
<?= $this->include('layouts/sidebar_mentor') ?>

<div class="container-fluid">

    <div class="row">

        <div class="col-md-2 sidebar">

            <div class="text-center py-4">

    <h3>
        🚀 StartUpSphere
    </h3>

    <hr>

    <img src="https://via.placeholder.com/80"
         class="rounded-circle mb-2">

    <h6 class="text-white">
        Dr Ahmad Rizal
    </h6>

    <small class="text-light">
        Mentor
    </small>

</div>

            <ul class="nav flex-column">

                <li class="nav-item">
                    <a href="/mentor" class="nav-link">
                        📊 Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/startups" class="nav-link">
                        🚀 Assigned Startups
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/feedback" class="nav-link">
                        💬 Reviews
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/feedback/create" class="nav-link">
                        💬 Feedback
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/notifications" class="nav-link">
                        🔔 Notifications
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/profile" class="nav-link">
                        👤 Profile
                    </a>
                </li>

            </ul>

        </div>

        <div class="col-md-10 p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">

            <h2>
                Mentor Dashboard
            </h2>

            <p class="text-muted">
                Welcome back, Mentor.
            </p>

            <a href="/notifications" class="btn btn-light">
                🔔 Notifications (4)
            </a>

                </div>

            <div class="row">

                <div class="col-md-3">
                    <div class="card bg-danger text-white shadow">
                        <div class="card-body">
                            <h5>🚀 Assigned Startups</h5>
                            <h2>8</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card bg-warning text-white shadow">
                        <div class="card-body">
                            <h5>⏳ Pending Reviews</h5>
                            <h2>4</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card bg-success text-dark shadow">
                        <div class="card-body">
                            <h5>📝 Completed Reviews</h5>
                            <h2>15</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card dashboard-card">
                        <div class="card-body">
                            <h5>Average Rating</h5>
                            <h2>4.8</h2>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card mt-4">

                <div class="card-header">
                    Assigned Startup Projects
                </div>

                <div class="card-body">

                    <table class="table">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Startup Name</th>
                                <th>Category</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>1</td>
                                <td>EduAI</td>
                                <td>Education</td>
                                <td>Reviewing</td>
                            </tr>

                            <tr>
                                <td>2</td>
                                <td>GreenCycle</td>
                                <td>Environment</td>
                                <td>Assigned</td>
                            </tr>

                            <tr>
                                <td>3</td>
                                <td>FoodGo</td>
                                <td>Food Tech</td>
                                <td>Completed</td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<?= $this->include('layouts/dashboard_footer') ?>