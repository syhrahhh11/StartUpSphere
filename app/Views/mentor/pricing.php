<?= $this->include('layouts/dashboard_header') ?>

<section class="dashboard-hero">

    <div class="hero-left">

        <h1>

            💰 Mentor Profile

        </h1>

        <p>

            Build your professional mentor profile so founders can learn about your expertise, experience, and availability before booking a consultation.

        </p>

    </div>

    <div class="hero-right">

        <img
            src="<?= base_url('assets/images/dashboard/founder-banner.png') ?>"
            alt="Mentor Profile">

    </div>

</section>

<div class="glass-card mt-5">

<form
method="post"
action="<?= base_url('mentor/pricing') ?>">

<div class="row">

    <!-- LEFT -->

    <div class="col-lg-6">

        <div class="mb-3">

            <label class="form-label">

                Specialization

            </label>

            <input
            type="text"
            name="specialization"
            class="form-control"
            value="<?= esc($pricing['specialization'] ?? '') ?>"
            placeholder="Example: Cyber Security">

        </div>

        <div class="mb-3">

            <label class="form-label">

                Qualification

            </label>

            <input
            type="text"
            name="qualification"
            class="form-control"
            value="<?= esc($pricing['qualification'] ?? '') ?>"
            placeholder="Example: PhD in Computer Science">

        </div>

        <div class="mb-3">

            <label class="form-label">

                Years of Experience

            </label>

            <input
            type="number"
            name="years_experience"
            class="form-control"
            value="<?= esc($pricing['years_experience'] ?? '') ?>">

        </div>

    </div>

    <!-- RIGHT -->

        <div class="mb-3">

            <label class="form-label">

                Availability

            </label>

            <select
            name="availability"
            class="form-select">

                <option value="Available"
                <?= (($pricing['availability'] ?? '')=="Available")?'selected':''; ?>>

                    Available

                </option>

                <option value="Busy"
                <?= (($pricing['availability'] ?? '')=="Busy")?'selected':''; ?>>

                    Busy

                </option>

                <option value="Offline"
                <?= (($pricing['availability'] ?? '')=="Offline")?'selected':''; ?>>

                    Offline

                </option>

            </select>

        </div>

    </div>

</div>

<hr>

<div class="mb-4">

<label class="form-label">

About Me

</label>

<textarea
rows="6"
name="profile_description"
class="form-control"
placeholder="Introduce yourself to founders..."><?= esc($pricing['profile_description'] ?? '') ?></textarea>

</div>

<button
class="btn btn-primary">

<i class="bi bi-check-circle-fill"></i>

Save Consultation Profile

</button>

</form>

</div>

<?= $this->include('layouts/dashboard_footer') ?>