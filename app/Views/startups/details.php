<?= $this->include('layouts/header') ?>

<style>
    body {
        background: linear-gradient(135deg, #F0FDF4, #ffffff);
    }

    .startup-details-header {
        background: linear-gradient(135deg, #34D399, #38BDF8);
        color: white;
        border-radius: 20px 20px 0 0;
    }

    .startup-details-card {
        border-radius: 24px;
        overflow: hidden;
        border: none;
        box-shadow: 0 15px 40px rgba(52,211,153,0.15);
    }
</style>

<div class="container py-5">

    <div class="card startup-details-card shadow">

        <div class="card-header startup-details-header">

            <h3 class="mb-0">
                Startup Details
            </h3>

        </div>

        <div class="card-body">

            <h2>
                EduAI
            </h2>

            <span class="badge bg-success">
                Approved
            </span>

            <hr>

            <div class="row">

                <div class="col-md-6">

                    <p>
                        <strong>Category:</strong>
                        Education Technology
                    </p>

                    <p>
                        <strong>Founder:</strong>
                        Nurul Syahirah
                    </p>

                    <p>
                        <strong>Mentor:</strong>
                        Dr Ahmad Rizal
                    </p>

                </div>

                <div class="col-md-6">

                    <p>
                        <strong>Funding Target:</strong>
                        RM50,000
                    </p>

                    <p>
                        <strong>Stage:</strong>
                        Prototype
                    </p>

                    <p>
                        <strong>Created Date:</strong>
                        20 June 2026
                    </p>

                </div>

            </div>

            <hr>

            <h5>Description</h5>

            <p>
                EduAI is an AI-powered learning platform that helps university students improve learning efficiency through personalized study recommendations, smart quizzes, and academic analytics.
            </p>

        </div>

    </div>

</div>

<?= $this->include('layouts/footer') ?>