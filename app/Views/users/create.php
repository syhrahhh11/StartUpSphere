<?= $this->include('layouts/header') ?>

<div class="container py-5">

    <div class="card">

        <div class="card-header">

            Add User

        </div>

        <div class="card-body">

            <form>

                <div class="mb-3">

                    <label>Full Name</label>

                    <input type="text"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label>Email</label>

                    <input type="email"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label>Role</label>

                    <select class="form-control">

                        <option>Admin</option>
                        <option>Founder</option>
                        <option>Mentor</option>

                    </select>

                </div>

                <button class="btn btn-primary">

                    Create User

                </button>

            </form>

        </div>

    </div>

</div>

<?= $this->include('layouts/footer') ?>