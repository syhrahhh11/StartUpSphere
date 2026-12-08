<?= $this->include('layouts/header') ?>

<section class="page-banner">

    <div class="container text-center">

        <h1>Pricing Plans</h1>

        <p>
            Flexible plans for founders, mentors and business partners.
        </p>

    </div>

</section>

<section class="py-5">

    <div class="container">

        <div class="row g-4">

            <!-- FREE -->

            <div class="col-lg-3">

                <div class="card p-4 h-100 text-center">

                    <h3>Free</h3>

                    <h2 class="my-3">RM0.00</h2>

                    <ul class="list-unstyled">
                        <li>1 Startup Project</li>
                        <li>Basic Dashboard</li>
                        <li>Community Access</li>
                        <li>Limited Mentor Requests</li>
                    </ul>

                    <a href="<?= base_url('login') ?>"
                    class="btn btn-outline-primary mt-auto">
                        Get Started
                    </a>

                </div>

            </div>

            <!-- FOUNDER PRO -->

            <div class="col-lg-3">

                <div class="card p-4 h-100 text-center pricing-featured">

                    <span class="badge bg-primary mb-3">
                        Most Popular
                    </span>

                    <h3>Founder Pro</h3>

                    <h2 class="my-3">RM9.90</h2>

                    <small>/month</small>

                    <ul class="list-unstyled mt-3">
                        <li>Unlimited Startups</li>
                        <li>Priority Mentor Matching</li>
                        <li>Startup Analytics</li>
                        <li>Premium Visibility</li>
                    </ul>

                    <a href="<?= base_url('login') ?>"
                    class="btn btn-primary mt-auto">
                        Subscribe
                    </a>

                </div>

            </div>

            <!-- STARTUP PRO -->

            <div class="col-lg-3">

                <div class="card p-4 h-100 text-center">

                    <h3>Startup Pro</h3>

                    <h2 class="my-3">RM19.90</h2>

                    <small>/month</small>

                    <ul class="list-unstyled mt-3">
                        <li>Everything in Founder Pro</li>
                        <li>Advanced Analytics</li>
                        <li>Featured Startup Listing</li>
                        <li>Investor Exposure</li>
                    </ul>

                    <a href="<?= base_url('login') ?>"
                    class="btn btn-primary mt-auto">
                        Subscribe
                    </a>

                </div>

            </div>

            <!-- CORPORATE -->

            <div class="col-lg-3">

                <div class="card p-4 h-100 text-center">

                    <h3>Corporate Partner</h3>

                    <h2 class="my-3">RM99.00</h2>

                    <small>/month</small>

                    <ul class="list-unstyled mt-3">
                        <li>Startup Recruitment</li>
                        <li>Brand Promotion</li>
                        <li>University Partnership</li>
                        <li>Event Sponsorship</li>
                    </ul>
                    
                    <a href="<?= base_url('login') ?>"
                    class="btn btn-primary mt-auto">
                        Subscribe
                    </a>
                    
                    </div>
                </div>

            </div>

        </div>

    </div>

</section>

<section class="bg-light py-5">

    <div class="container">

        <h2 class="text-center mb-5">
            Revenue Model
        </h2>

        <div class="row g-4">

            <!-- Subscriptions -->

            <div class="col-md-3">

                <div class="card p-4 h-100 text-center shadow-sm">

                    <div class="mb-3">

                        <i class="bi bi-credit-card-2-front-fill fs-1 text-primary"></i>

                    </div>

                    <h4>

                        Subscriptions

                    </h4>

                    <p>

                        Monthly subscription plans for founders to unlock premium startup management features and exclusive platform benefits.

                    </p>

                </div>

            </div>

            <!-- Sponsored Listings -->

            <div class="col-md-3">

                <div class="card p-4 h-100 text-center shadow-sm">

                    <div class="mb-3">

                        <i class="bi bi-megaphone-fill fs-1 text-success"></i>

                    </div>

                    <h4>

                        Sponsored Listings

                    </h4>

                    <p>

                        Featured startup promotions that increase visibility and attract mentors, investors and potential collaborators.

                    </p>

                </div>

            </div>

            <!-- Corporate Partnerships -->

            <div class="col-md-3">

                <div class="card p-4 h-100 text-center shadow-sm">

                    <div class="mb-3">

                        <i class="bi bi-building-fill fs-1 text-warning"></i>

                    </div>

                    <h4>

                        Corporate Partnerships

                    </h4>

                    <p>

                        Collaboration opportunities with universities, government agencies and industry partners to support innovation.

                    </p>

                </div>

            </div>

            <!-- Advertising -->

            <div class="col-md-3">

                <div class="card p-4 h-100 text-center shadow-sm">

                    <div class="mb-3">

                        <i class="bi bi-badge-ad-fill fs-1 text-danger"></i>

                    </div>

                    <h4>

                        Advertising

                    </h4>

                    <p>

                        Targeted advertising services for startup-related products, services and entrepreneurial ecosystem partners.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<?= $this->include('layouts/footer') ?>