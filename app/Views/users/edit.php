<?= $this->include('layouts/dashboard_header') ?>

<div class="page-header">

<h1 class="page-title">

✏️ Edit User

</h1>

</div>

<div class="glass-card">

<form
method="post"
action="<?= base_url('users/update/'.$user['id']) ?>"
enctype="multipart/form-data">

<div class="mb-3">

<label>

Full Name

</label>

<input
type="text"
name="fullname"
class="form-control"
value="<?= esc($user['fullname']) ?>">

</div>

<div class="mb-3">

<label>

Email

</label>

<input
type="email"
name="email"
class="form-control"
value="<?= esc($user['email']) ?>">

</div>

<div class="mb-3">

<label>

Role

</label>

<select
name="role"
class="form-select">

<option value="admin"
<?= $user['role']=="admin"?"selected":"" ?>>

Admin

</option>

<option value="founder"
<?= $user['role']=="founder"?"selected":"" ?>>

Founder

</option>

<option value="mentor"
<?= $user['role']=="mentor"?"selected":"" ?>>

Mentor

</option>

</select>

</div>

<div class="mb-3">

<label>

New Password

</label>

<input
type="password"
name="password"
class="form-control">

<small>

Leave blank if no change.

</small>

</div>

<div class="mb-3">

<label>

Profile Picture

</label>

<input
type="file"
name="profile_picture"
class="form-control">

</div>

<button
class="btn btn-primary">

Update User

</button>

</form>

</div>

<?= $this->include('layouts/dashboard_footer') ?>