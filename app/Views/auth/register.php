<?= $this->include('layouts/header') ?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card p-4 shadow">

                <h2 class="text-center mb-4">

                    Register

                </h2>

                <form
                    action="<?= base_url('register/save') ?>"
                    method="post"
                    enctype="multipart/form-data">

                    <!-- Full Name -->

                    <div class="mb-3">

                        <label class="form-label">

                            Full Name

                        </label>

                        <input
                            type="text"
                            name="fullname"
                            class="form-control"
                            required>

                    </div>

                    <!-- Email -->

                    <div class="mb-3">

                        <label class="form-label">

                            Email

                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            required>

                    </div>

                    <!-- Password -->

                    <div class="mb-3">

                        <label class="form-label">

                            Password

                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            required>

                    </div>

                    <!-- Role -->

                    <div class="mb-3">

                        <label class="form-label">

                            Role

                        </label>

                        <select
                            name="role"
                            class="form-select">

                            <option value="founder">

                                Founder

                            </option>

                            <option value="mentor">

                                Mentor

                            </option>

                        </select>

                    </div>

                    <!-- Profile Picture -->

                    <div class="mb-4">

                        <label class="form-label">

                            Profile Picture

                        </label>

                        <input
                            type="file"
                            name="profile_picture"
                            class="form-control"
                            accept="image/*">

                    </div>

                    <button
                        class="btn btn-primary w-100">

                        Register

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?= $this->include('layouts/footer') ?>