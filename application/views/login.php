<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">

</head>
<body>

<div class="container">

<h2>Login</h2>
<?php if($this->session->flashdata('success')){ ?>
<div class="alert alert-success">
<?php echo $this->session->flashdata('success'); ?>
</div>
<?php } ?>

<?php if($this->session->flashdata('error')){ ?>
<div class="alert alert-error">
<?php echo $this->session->flashdata('error'); ?>
</div>
<?php } ?>

<form method="post" action="<?php echo base_url('index.php/auth/loginCheck'); ?>">

<div class="form-group">
<label>Email</label>
<input type="text" name="email">
</div>

<div class="form-group">
<label>Password</label>
<input type="password" name="password">
</div>

<button type="submit">Login</button>

</form>

<div class="link">
<a href="<?php echo base_url('index.php/auth/signup'); ?>">Create Account</a>
</div>

</div>

</body>
</html>