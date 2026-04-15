<!DOCTYPE html>
<html>
<head>
    <title>User List</title>

    <!-- FONT AWESOME (Icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body{ font-family:Arial; background:#ecf0f1; padding:20px; }

        table{
            width:100%;
            border-collapse:collapse;
            background:#fff;
        }

        table th, table td{
            padding:10px;
            border:1px solid #ddd;
            text-align:center;
        }

        th{
            background:#2c3e50;
            color:#fff;
        }

        img{
            width:50px;
            height:50px;
            border-radius:50%;
        }

        .btn{
            padding:5px 10px;
            text-decoration:none;
            border-radius:3px;
        }

        .edit{
            color:blue;
        }

        .delete{
            color:red;
        }

    </style>
</head>
<body>

<h2>User Management</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Image</th>
        <th>Action</th>
    </tr>

    <?php foreach($users as $u){ ?>
    <tr>
        <td><?php echo $u['id']; ?></td>
        <td><?php echo $u['name']; ?></td>
        <td><?php echo $u['email']; ?></td>
        <td>
            <img src="<?php echo base_url('uploads/'.$u['profile_image']); ?>">
        </td>
        <td>
            <!-- EDIT -->
            <a href="<?php echo base_url('index.php/auth/editUser/'.$u['id']); ?>" class="edit">
                <i class="fa fa-edit"></i>
            </a>

            <!-- DELETE -->
            <a href="<?php echo base_url('index.php/auth/deleteUser/'.$u['id']); ?>" 
               class="delete"
               onclick="return confirm('Are you sure?')">
                <i class="fa fa-trash"></i>
            </a>
        </td>
    </tr>
    <?php } ?>

</table>

</body>
</html>