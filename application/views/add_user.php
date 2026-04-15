<h2>Add User</h2>

<form method="post" action="<?php echo base_url('index.php/auth/saveUser'); ?>">

    Name:<br>
    <input type="text" name="name"><br><br>

    Email:<br>
    <input type="email" name="email"><br><br>

    Password:<br>
    <input type="password" name="password"><br><br>

    <button type="submit">Add User</button>

</form>