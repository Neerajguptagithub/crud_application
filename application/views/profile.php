<!DOCTYPE html>
<html>
<head>

<title>Profile</title>

<link rel="stylesheet" href="<?php echo base_url('assets/css/admin.css'); ?>">

</head>

<body>

<div class="profile-container">

<h2>My Profile</h2>

<img src="<?php echo base_url('uploads/'.$user['image']); ?>" width="120">

<form method="post" action="<?php echo base_url('index.php/auth/updateProfile'); ?>" enctype="multipart/form-data">

<label>Name</label>
<input type="text" name="name" value="<?php echo $user['name']; ?>">

<label>Email</label>
<input type="email" name="email" value="<?php echo $user['email']; ?>">

<label>Profile Image</label>
<input type="file" name="image">

<button type="submit">Update Profile</button>

</form>

</div>

</body>
</html>