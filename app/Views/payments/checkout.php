<?= $this->include('layouts/dashboard_header') ?>

<section class="dashboard-hero">

    <div class="hero-left">

        <h1>
            💳 Consultation Checkout
        </h1>

        <p>
            Complete your payment before the mentor can schedule your consultation.
        </p>

    </div>

    <div class="hero-right">

        <img
            src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>"
            alt="Checkout">

    </div>

</section>

<form action="<?= base_url('payments/process/'.$request['id']) ?>" method="POST">

<!-- Consultation Information -->

<div class="glass-card mt-4 mb-4">

<div class="row align-items-center">

<div class="col-lg-2 text-center">

<img
src="<?= base_url('assets/images/default-user.png') ?>"
style="width:100px;height:100px;border-radius:50%;object-fit:cover;">

</div>

<div class="col-lg-10">

<h3>

<?= esc($request['mentor_name']) ?>

</h3>

<p>

<strong>Startup :</strong>

<?= esc($request['startup_name']) ?>

</p>

<p>

<strong>Founder :</strong>

<?= esc($request['founder_name']) ?>

</p>

<p>

<strong>Status :</strong>

<span class="badge bg-warning">

<?= esc($request['status']) ?>

</span>

</p>

</div>

</div>

</div>

<!-- Consultation Package -->

<div class="glass-card mb-4">

<h3 class="mb-4">

Choose Consultation Package

</h3>

<div class="row">

<div class="col-lg-4">

<div class="card h-100 shadow rounded-4">

<div class="card-body text-center">

<h4>🥉 Basic</h4>

<p>30 Minutes</p>

<h2>

RM <?= number_format($request['consultation_fee'],2) ?>

</h2>

<input
type="radio"
name="package"
value="Basic"
data-price="<?= $request['consultation_fee'] ?>"
checked>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card h-100 shadow rounded-4">

<div class="card-body text-center">

<h4>🥈 Standard</h4>

<p>60 Minutes</p>

<h2>

RM <?= number_format($request['consultation_fee']*2,2) ?>

</h2>

<input
type="radio"
name="package"
value="Standard"
data-price="<?= $request['consultation_fee']*2 ?>">

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card h-100 shadow rounded-4">

<div class="card-body text-center">

<h4>🥇 Premium</h4>

<p>120 Minutes</p>

<h2>

RM <?= number_format($request['consultation_fee']*3,2) ?>

</h2>

<input
type="radio"
name="package"
value="Premium"
data-price="<?= $request['consultation_fee']*3 ?>">

</div>

</div>

</div>

</div>

</div>

<!-- Payment Method -->

<div class="glass-card mb-4">

<h3>

Payment Method

</h3>

<div class="form-check mt-3">

<input
class="form-check-input"
type="radio"
name="payment_method"
value="Touch n Go"
checked>

<label class="form-check-label">

📱 Touch 'n Go eWallet

</label>

</div>

<div class="form-check">

<input
class="form-check-input"
type="radio"
name="payment_method"
value="FPX">

<label class="form-check-label">

🏦 FPX Online Banking

</label>

</div>

<div class="form-check">

<input
class="form-check-input"
type="radio"
name="payment_method"
value="Credit Card">

<label class="form-check-label">

💳 Credit / Debit Card

</label>

</div>

</div>

<!-- Order Summary -->

<div class="glass-card">

<h3>

Order Summary

</h3>

<hr>

<div class="d-flex justify-content-between">

<span>Consultation Fee</span>

<strong id="totalPrice">

RM <?= number_format($request['consultation_fee'],2) ?>

</strong>

</div>

<input
type="hidden"
name="amount"
id="amountInput"
value="<?= $request['consultation_fee'] ?>">

<hr>

<button
class="btn btn-success btn-lg w-100">

<i class="bi bi-credit-card-fill"></i>

Proceed to Payment

</button>

</div>

</form>

<script>

const radios=document.querySelectorAll("input[name='package']");
const total=document.getElementById("totalPrice");
const amount=document.getElementById("amountInput");

radios.forEach(r=>{

r.addEventListener("change",()=>{

let price=parseFloat(r.dataset.price);

total.innerHTML="RM "+price.toFixed(2);

amount.value=price;

});

});

</script>

<?= $this->include('layouts/dashboard_footer') ?>