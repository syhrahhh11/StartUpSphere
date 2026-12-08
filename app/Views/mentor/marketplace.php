<?= $this->include('layouts/dashboard_header') ?>

<!-- ================= HERO ================= -->

<section class="dashboard-hero">

    <div class="hero-left">

        <h1>
            👨‍🏫 Mentor Marketplace
        </h1>

        <p>
            Discover experienced mentors and request consultation for your startup.
        </p>

    </div>

    <div class="hero-right">

        <img
            src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>"
            alt="Mentor Marketplace">

    </div>

</section>

<!-- ================= STATISTICS ================= -->

<div class="row g-4 mt-4">

    <div class="col-md-4">

        <div class="dashboard-card card-purple">

            <i class="bi bi-people-fill"></i>

            <h3><?= $totalMentor ?></h3>

            <p>Total Mentors</p>

        </div>

    </div>

    <div class="col-md-4">

        <div class="dashboard-card card-blue">

            <i class="bi bi-star-fill"></i>

            <h3>5.0</h3>

            <p>Average Rating</p>

        </div>

    </div>

    <div class="col-md-4">

    <div class="dashboard-card card-green">

        <i class="bi bi-currency-dollar"></i>

        <h3>

            RM

            <?= !empty($mentors) ? number_format(min(array_column($mentors,'consultation_fee')),2) : '0.00' ?>

        </h3>

        <p>Lowest Consultation Fee</p>

    </div>

</div>

</div>

<!-- ================= SEARCH ================= -->

<div class="glass-card mt-5">

    <form method="GET">

        <div class="row">

            <div class="col-lg-10">

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search mentor, specialization or qualification..."
                    value="<?= esc($search) ?>">

            </div>

            <div class="col-lg-2">

                <button class="btn btn-primary w-100">

                    <i class="bi bi-search"></i>

                    Search

                </button>

            </div>

        </div>

    </form>

</div>

<!-- ================= MENTOR LIST ================= -->

<div class="row mt-4">

<?php if(!empty($mentors)): ?>

<?php foreach($mentors as $mentor): ?>

<div class="col-lg-4 mb-4">

<div class="glass-card h-100 text-center">

<?php if(!empty($mentor['profile_picture'])): ?>

<img

src="<?= base_url('uploads/profile/'.$mentor['profile_picture']) ?>"

class="rounded-circle mb-3"

width="110"

height="110"

style="object-fit:cover;">

<?php else: ?>

<img

src="<?= base_url('assets/images/default-user.png') ?>"

class="rounded-circle mb-3"

width="110">

<?php endif; ?>

<h4>

<?= esc($mentor['fullname']) ?>

</h4>

<p class="text-primary fw-bold">

<?= esc($mentor['specialization']) ?>

</p>

<hr>

<p>

<b>Qualification</b><br>

<?= esc($mentor['qualification']) ?>

</p>

<p>

<b>Experience</b><br>

<?= esc($mentor['years_experience']) ?> Years

</p>

<p>

<b>Availability</b><br>

<?= esc($mentor['availability']) ?>

</p>

<div class="mb-3">

<?php

$rating = round($mentor['average_rating']);

for($i=1;$i<=5;$i++)
{
    if($i <= $rating)
    {
        echo '<i class="bi bi-star-fill text-warning"></i>';
    }
    else
    {
        echo '<i class="bi bi-star text-warning"></i>';
    }
}

?>

<br>

<small class="text-muted">

<?= number_format($mentor['average_rating'],1) ?>

(<?= $mentor['total_reviews'] ?> Reviews)

</small>

</div>

<h4 class="text-success">

RM <?= number_format($mentor['consultation_fee'],2) ?>

</h4>

<div class="d-grid gap-2 mt-3">

<a
href="<?= base_url('mentor/profile/'.$mentor['mentor_id']) ?>"
class="btn btn-outline-primary">

<i class="bi bi-person-fill"></i>

View Profile

</a>

<a
href="<?= base_url('mentor-request/create?mentor='.$mentor['mentor_id']) ?>"
class="btn btn-primary">

<i class="bi bi-send-fill"></i>

Request Mentor

</a>

</div>

</div>

</div>

<?php endforeach; ?>

<?php else: ?>

<div class="col-12">

<div class="glass-card text-center py-5">

<i class="bi bi-person-x display-1 text-muted"></i>

<h3 class="mt-3">

No Mentor Available

</h3>

<p class="text-muted">

No mentor profile has been created yet.

</p>

</div>

</div>

<?php endif; ?>

</div>

<?= $this->include('layouts/dashboard_footer') ?>