<?= $this->include('layouts/header') ?>

<section class="hero">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <h1 class="display-4 fw-bold">
                    Transform Student Ideas Into Successful Startups
                </h1>

                <p class="lead mt-3">
                    StartUpSphere is a digital entrepreneurship platform that connects student founders with mentors, team members and startup opportunities. Our mission is to empower university students to transform innovative ideas into successful businesses.
                </p>

                <a href="/register" class="btn btn-light btn-lg me-2">
                    Get Started
                </a>

                <a href="/about" class="btn btn-outline-light btn-lg">
                    Learn More
                </a>

            </div>

            <div class="col-lg-6 text-center">

                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                     class="img-fluid"
                     width="350">

            </div>

        </div>

    </div>

</section>

<section class="stats py-5">

    <div class="container">

        <div class="row text-center g-4">

    <div class="col-6 col-lg-3">
        <div class="card p-4 h-100">
            <h2>500+</h2>
            <p class="mb-0">Student Founders</p>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card p-4 h-100">
            <h2>120+</h2>
            <p class="mb-0">Mentors</p>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card p-4 h-100">
            <h2>80+</h2>
            <p class="mb-0">Successful Startups</p>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card p-4 h-100">
            <h2>15+</h2>
            <p class="mb-0">University Partners</p>
        </div>
    </div>

</div>

    </div>

</section>

<section class="features py-5">

    <div class="container">

        <h2 class="text-center mb-5">
            Why Choose StartUpSphere?
        </h2>

        <div class="row">

            <div class="col-md-4">

                <div class="card p-4 h-100">

                    <h4>Startup Submission</h4>

                    <p>
                        Submit startup ideas and receive feedback from experts.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card p-4 h-100">

                    <h4>Mentor Matching</h4>

                    <p>
                        Connect with experienced mentors based on expertise.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card p-4 h-100">

                    <h4>Team Recruitment</h4>

                    <p>
                        Build your dream startup team with talented students.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="cta py-5">

    <div class="container text-center">

        <h2>
            Ready To Launch Your Startup?
        </h2>

        <p class="mb-4">
            Join the next generation of student entrepreneurs.
        </p>

        <a href="/register"
           class="btn btn-primary btn-lg">
            Join Now
        </a>

    </div>

</section>

<?= $this->include('layouts/footer') ?>