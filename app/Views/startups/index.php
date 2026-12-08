<?= $this->include('layouts/dashboard_header') ?>

<!-- ======================================================
     My Startup Page
     This page displays all startups owned by Founder.
====================================================== -->

<section class="dashboard-hero">

<div class="hero-left">

    <div>

        <h1 class="page-title">

            🚀 My Startups

        </h1>

        <p class="page-subtitle">

            Manage your startup projects and monitor their progress.

        </p>

    </div>

    <a
        href="<?= base_url('startups/create') ?>"
        class="btn btn-primary">

        <i class="bi bi-plus-circle-fill"></i>

        Add Startup

    </a>

</div>

<!-- ===========================================
     Banner
=========================================== -->

<div class="hero-right">

    <img
        src="<?= base_url('assets/images/dashboard/startup-banner.png') ?>"
        class="img-fluid rounded-4">

</div>

</section>

<!-- ===========================================
     Search & Filter
=========================================== -->

<div class="glass-card mt-5 shadow-lg">

<form method="GET">

<div class="row g-3">

    <!-- Search -->

    <div class="col-lg-5">

        <input
            type="text"
            name="search"
            value="<?= esc($search ?? '') ?>"
            class="form-control"
            placeholder="🔍 Search Startup">

    </div>

    <!-- Category -->

    <div class="col-lg-3">

        <select name="category" class="form-select">

        <option value="">

        All Categories

        </option>

        <?php foreach($categories as $row): ?>

        <option
        value="<?= $row['category']; ?>"
        <?= (($category ?? '')==$row['category'])?'selected':''; ?>>

        <?= $row['category']; ?>

        </option>

        <?php endforeach; ?>

        </select>

    </div>

    <!-- Status -->

    <div class="col-lg-2">

        <select
            name="status"
            class="form-select">

            <option value="">

                All Status

            </option>

            <option value="Pending"
                <?= (($status ?? '')=="Pending")?'selected':''; ?>>

                Pending

            </option>

            <option value="Approved"
                <?= (($status ?? '')=="Approved")?'selected':''; ?>>

                Approved

            </option>

            <option value="Rejected"
                <?= (($status ?? '')=="Rejected")?'selected':''; ?>>

                Rejected

            </option>

        </select>

    </div>

    <!-- Filter Button -->

    <div class="col-lg-2">

        <button
            type="submit"
            class="btn btn-primary w-100">

            <i class="bi bi-funnel-fill"></i>

            Filter

        </button>

    </div>

</div>

</form>

</div>

<!-- ===========================================
     Startup Table
=========================================== -->

<div class="glass-card mt-5 shadow-lg">

    <table class="table table-hover align-middle">

        <thead>

            <tr>

                <th>ID</th>

                <th>Startup Name</th>

                <th>Category</th>

                <th>Status</th>

                <th width="220">

                    Action

                </th>

            </tr>

        </thead>

        <tbody>

        <?php foreach($startups as $startup): ?>

            <tr>

                <td>

                    <?= $startup['id'] ?>

                </td>

                <td>

                    <strong>

                        <?= esc($startup['startup_name']) ?>

                    </strong>

                </td>

                <td>

                    <?= esc($startup['category']) ?>

                </td>

                <td>

                    <?php

                    $status=$startup['status'];

                    ?>

                    <?php if($status=="Approved"): ?>

                        <span class="badge bg-success">

                            Approved

                        </span>

                    <?php elseif($status=="Rejected"): ?>

                        <span class="badge bg-danger">

                            Rejected

                        </span>

                    <?php else: ?>

                        <span class="badge bg-warning">

                            Pending

                        </span>

                    <?php endif; ?>

                </td>

                <td>

                    <a
                        href="<?= base_url('startups/view/'.$startup['id']) ?>"
                        class="btn btn-info btn-sm">

                        <i class="bi bi-eye-fill"></i>

                    </a>

                    <a
                        href="<?= base_url('startups/edit/'.$startup['id']) ?>"
                        class="btn btn-warning btn-sm">

                        <i class="bi bi-pencil-square"></i>

                    </a>

                    <a
                        href="<?= base_url('startups/delete/'.$startup['id']) ?>"
                        class="btn btn-danger btn-sm delete-btn">

                        <i class="bi bi-trash-fill"></i>

                    </a>

                </td>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

</div>

<?= $this->include('layouts/dashboard_footer') ?>