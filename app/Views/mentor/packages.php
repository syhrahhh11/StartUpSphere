<?= $this->include('layouts/dashboard_header') ?>

<section class="dashboard-hero">

    <div class="hero-left">

        <h1>

            📦 Consultation Packages

        </h1>

        <p>

            Create and manage consultation packages for founders. Set different pricing and durations for your mentoring services.

        </p>

    </div>

    <div class="hero-right">

        <img
            src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>"
            alt="Packages">

    </div>

</section>

<div class="glass-card mt-5">

<form
method="POST"
action="<?= base_url('mentor/packages') ?>">

<div class="row">

<div class="col-lg-4">

<div class="card border-0 shadow rounded-4 p-4 h-100 bg-primary text-white">

<h3>🥉 Basic</h3>

<p>30 Minutes</p>

<div class="mb-3">

<label>Price (RM)</label>

<input
type="number"
step="0.01"
name="price"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
rows="4"
class="form-control"
placeholder="Example: Startup idea validation"></textarea>

</div>

<input
type="hidden"
name="package_name"
value="Basic">

<input
type="hidden"
name="duration"
value="30">

<button
class="btn btn-light w-100 fw-bold">

Save Basic

</button>

</div>

</div>

<div class="col-lg-4">

<div class="card border-0 shadow rounded-4 p-4 h-100 bg-success text-white">

<h3>🥈 Standard</h3>

<p>60 Minutes</p>

<div class="mb-3">

<label>Price (RM)</label>

<input
type="number"
step="0.01"
name="price"
class="form-control">

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
rows="4"
class="form-control"></textarea>

</div>

<input
type="hidden"
name="package_name"
value="Standard">

<input
type="hidden"
name="duration"
value="60">

<button
class="btn btn-light w-100 fw-bold">

Save Standard

</button>

</div>

</div>

<div class="col-lg-4">

<div class="card border-0 shadow rounded-4 p-4 h-100 bg-warning">

<h3>🥇 Premium</h3>

<p>120 Minutes</p>

<div class="mb-3">

<label>Price (RM)</label>

<input
type="number"
step="0.01"
name="price"
class="form-control">

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
rows="4"
class="form-control"></textarea>

</div>

<input
type="hidden"
name="package_name"
value="Premium">

<input
type="hidden"
name="duration"
value="120">

<button
class="btn btn-dark w-100 fw-bold">

Save Premium

</button>

</div>

</div>

</div>

</form>

</div>

<?= $this->include('layouts/dashboard_footer') ?>