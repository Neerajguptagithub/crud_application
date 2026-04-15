<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min .css">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial;
        }

        body{
            display:flex;
            flex-direction:column;
            height:100vh;
        }

        /* HEADER */
        .header{
            height:60px;
            background:#2c3e50;
            color:#fff;
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:0 20px;
        }

        .profile{
            position:relative;
            cursor:pointer;
        }

        .profile img{
            width:40px;
            height:40px;
            border-radius:50%;
            border:2px solid #fff;
        }

        .dropdown{
            position:absolute;
            right:0;
            top:55px;
            background:#fff;
            width:150px;
            display:none;
            box-shadow:0 3px 10px rgba(0,0,0,0.2);
            border-radius:5px;
        }

        .dropdown a{
            display:block;
            padding:10px;
            color:#000;
            text-decoration:none;
        }

        .dropdown a:hover{
            background:#f1f1f1;
        }

        /* MAIN */
        .container{
            display:flex;
            flex:1;
        }

        /* SIDEBAR */
        .sidebar{
            width:220px;
            background:#34495e;
            color:#fff;
            padding:20px;
        }

        .sidebar h3{
            margin-bottom:15px;
        }

        .sidebar a{
            display:block;
            padding:10px;
            color:#fff;
            text-decoration:none;
            border-radius:5px;
            margin-bottom:5px;
        }

        .sidebar a:hover,
        .sidebar a.active{
            background:#2c3e50;
        }

        /* CONTENT */
        .content{
            flex:1;
            padding:20px;
            background:#ecf0f1;
            overflow:auto;
        }

        .card{
            background:#fff;
            padding:20px;
            border-radius:8px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
        }

        /* BUTTON */
        .btn{
            padding:8px 15px;
            border:none;
            border-radius:5px;
            text-decoration:none;
            color:#fff;
        }

        .btn-success{ background:#2ecc71; }
        .btn-danger{ background:#e74c3c; }
        .btn-primary{ background:#3498db; }

        /* TABLE */
        table{
            width:100%;
            border-collapse:collapse;
            margin-top:10px;
        }

        table th, table td{
            padding:10px;
            text-align:center;
            border-bottom:1px solid #ddd;
        }

        table th{
            background:#2c3e50;
            color:#fff;
        }

        table tr:hover{
            background:#f9f9f9;
        }

        /* FOOTER */
        .footer{
            height:40px;
            background:#2c3e50;
            color:#fff;
            text-align:center;
            line-height:40px;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="header">
    <h2>My Dashboard</h2>

    <div class="profile" onclick="toggleDropdown()">
        <img src="<?php echo base_url('uploads/'.$this->session->userdata('profile_image')); ?>">
        
        <div class="dropdown" id="dropdown">
            <a href="#"><i class="fa fa-user"></i> Profile</a>
            <a href="#"><i class="fa fa-cog"></i> Settings</a>
            <a href="<?php echo base_url('index.php/auth/logout');?>"><i class="fa fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
</div>

<!-- MAIN -->
<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h3>Menu</h3>

        <a href="<?php echo base_url('index.php/auth/dashboard'); ?>" 
           class="<?php echo ($page=='dashboard')?'active':''; ?>">
           <i class="fa fa-home"></i> Dashboard
        </a>

        <a href="<?php echo base_url('index.php/auth/users'); ?>" 
           class="<?php echo ($page=='users')?'active':''; ?>">
           <i class="fa fa-users"></i> Users
        </a>

        <a href="#"><i class="fa fa-chart-bar"></i> Reports</a>
        <a href="#"><i class="fa fa-cog"></i> Settings</a>
    </div>

    <!-- CONTENT -->
    <div class="content">

<?php if(isset($page) && $page == 'users'){ ?>

    <!-- USER LIST -->

    <div class="card">
        <div style="display:flex; justify-content:space-between;">
            <h2>User Management</h2>

            <a href="<?php echo base_url('index.php/auth/addUser'); ?>" class="btn btn-success">
                <i class="fa fa-user-plus"></i> Add User
            </a>
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>FirstName</th>
                <th>LastName</th>
                <th>FatherName</th>
                <th>MotherName</th>
                <th>Dob</th>
                <th>Email</th>
                <th>Image</th>
                <th>Action</th>
            </tr>

            <?php foreach($users as $u){ ?>
            <tr>
                <td><?php echo $u['id']; ?></td>
                <td><?php echo $u['name']; ?></td>
                <td><?php echo $u['lastname']; ?></td>
                <td><?php echo $u['fathername']; ?></td>
                <td><?php echo $u['mothername']; ?></td>
                <td><?php echo $u['dob']; ?></td>
                <td><?php echo $u['email']; ?></td>
                <td>
                    <img src="<?php echo base_url('uploads/'.$u['profile_image']); ?>" width="40" style="border-radius:50%;">
                </td>
                <td>
                    <a href="<?php echo base_url('index.php/auth/editUser/'.$u['id']); ?>" class="btn btn-primary">
                        <i class="fa fa-edit"></i>
                    </a>

                    <a href="<?php echo base_url('index.php/auth/deleteUser/'.$u['id']); ?>" 
                       onclick="return confirm('Delete?')" 
                       class="btn btn-danger">
                        <i class="fa fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php } ?>

        </table>
    </div>

<?php } elseif(isset($page) && $page == 'add_user'){ ?>

    <!-- ADD USER FORM -->

    <div class="card" style="max-width:500px; margin:auto;">
        <h2>Add User</h2>

        <form method="post" action="<?php echo base_url('index.php/auth/saveUser'); ?>">

            <label>Name</label><br>
            <input type="text" name="name" style="width:100%; padding:8px;"><br><br>

            <label>Email</label><br>
            <input type="email" name="email" style="width:100%; padding:8px;"><br><br>

            <label>Password</label><br>
            <input type="password" name="password" style="width:100%; padding:8px;"><br><br>

            <button type="submit" class="btn btn-success">
                <i class="fa fa-save"></i> Save User
            </button>

            <a href="<?php echo base_url('index.php/auth/users'); ?>" class="btn btn-danger">
                Cancel
            </a>

        </form>
    </div>
    




<?php } elseif(isset($page) && $page == 'edit_user'){ ?>

    <!-- EDIT USER -->
    <div class="card" style="max-width:500px;margin:auto;">
        <h2>Edit User</h2>

        <form method="post" action="<?php echo base_url('index.php/auth/updateUser/'.$user['id']); ?>">
            user<input type="text" name="name" value="<?php echo $user['name']; ?>" style="width:100%;padding:8px;"><br><br>
           email <input type="email" name="email" value="<?php echo $user['email']; ?>" style="width:100%;padding:8px;"><br><br>
            Password <input type="text" name="password" value="<?php echo $user['password']; ?>" style="width:100%;padding:8px;"><br><br>

            <button class="btn btn-success">Update</button>
            <a href="<?php echo base_url('index.php/auth/users'); ?>" class="btn btn-danger">Cancel</a>
        </form>
    </div>

<?php } else { ?>

    <!-- DASHBOARD -->

     <div class="card">
            <h2>Welcome <?php echo $this->session->userdata('name'); ?></h2>
            <p><strong>Email:</strong> <?php echo $this->session->userdata('email'); ?></p>
        </div>

        <br>

        <div style="display:flex; gap:20px; flex-wrap:wrap;">
            <div class="card" style="width:300px;">
                <h3>Users Distribution</h3>
                <canvas id="pieChart"></canvas>
            </div>

            <div class="card" style="width:300px;">
                <h3>Monthly Sales</h3>
                <canvas id="barChart"></canvas>
            </div>

            <div class="card" style="width:300px;">
                <h3>Traffic Growth</h3>
                <canvas id="lineChart"></canvas>
            </div>
        </div>

<?php } ?>

</div>


</div>

<!-- FOOTER -->
<div class="footer">
    Develop by Neeraj Gupta
</div>

<script>
function toggleDropdown(){
    var d = document.getElementById("dropdown");
    d.style.display = (d.style.display === "block") ? "none" : "block";
}

window.onclick = function(e){
    if(!e.target.closest('.profile')){
        document.getElementById("dropdown").style.display = "none";
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
<?php if(!isset($page) || $page=='dashboard'){ ?>

new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
        labels: ['Admin', 'Users', 'Guests'],
        datasets: [{ data: [10,50,30], backgroundColor:['#e74c3c','#3498db','#2ecc71'] }]
    }
});

new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: ['Jan','Feb','Mar','Apr'],
        datasets: [{ label:'Sales', data:[120,190,300,250], backgroundColor:'#3498db' }]
    }
});

new Chart(document.getElementById('lineChart'), {
    type: 'line',
    data: {
        labels: ['Week1','Week2','Week3','Week4'],
        datasets: [{ label:'Visitors', data:[50,100,150,200], borderColor:'#2ecc71', fill:false }]
    }
});

<?php } ?>
</script>

</body>
</html>