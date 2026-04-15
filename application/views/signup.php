<!DOCTYPE html>
<html>
<head>
<title>Signup</title>

<link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">

</head>
<body>

<div class="container">

<h2>Signup</h2>

<?php echo validation_errors('<div class="alert alert-error">','</div>'); ?>

<form method="post" action="<?php echo base_url('index.php/auth/signupSave'); ?>" enctype="multipart/form-data">

<div class="form-group">
<label>First Name</label>
<input type="text" name="name">
</div>

<div class="form-group">
<label>Last Name</label>
<input type="text" name="lastname">
</div>


<div class="form-group">
<label>Father Name</label>
<input type="text" name="fathername">
</div>


<div class="form-group">
<label>Mother Name</label>
<input type="text" name="mothername">
</div>


<div class="form-group">
<label>DOB</label>
<input type="date" name="dob">
</div>




<div class="form-group">
<label>Email</label>
<input type="text" name="email">
</div>

<div class="form-group">
<label>Password</label>
<input type="password" name="password">
</div>

<div class="form-group">
<label>Profile Image</label>
<input type="file" name="profile_image">
</div>

<button type="submit">Signup</button>

</form>

<div class="link">
<a href="<?php echo base_url('index.php/auth/login'); ?>">Login</a>
</div>

</div>

</body>
</html>