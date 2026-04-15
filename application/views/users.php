<h2>User List</h2>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Action</th>
</tr>

<?php foreach($users as $u){ ?>

<tr>

<td><?php echo $u['id']; ?></td>
<td><?php echo $u['name']; ?></td>
<td><?php echo $u['email']; ?></td>

<td>

<a href="<?php echo base_url('index.php/auth/editUser/'.$u['id']); ?>">Edit</a>

<a href="<?php echo base_url('index.php/auth/deleteUser/'.$u['id']); ?>">Delete</a>

</td>

</tr>

<?php } ?>

</table>