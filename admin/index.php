<?php
    session_start();
    include('../includes/dbconn.php');
    if(isset($_POST['login'])){
    $username=$_POST['username'];
    $password=$_POST['password'];
    $password = md5($password);
    $stmt=$mysqli->prepare("SELECT username,email,password,id FROM admin WHERE (userName=?|| email=?) and password=? ");
		$stmt->bind_param('sss',$username,$username,$password);
		$stmt->execute();
		$stmt -> bind_result($username,$username,$password,$id);
		$rs=$stmt->fetch();
		$_SESSION['id']=$id;
		$uip=$_SERVER['REMOTE_ADDR'];
		$ldate=date('d/m/Y h:i:s', time());
		if($rs){
			header("location:dashboard.php");
				} else {
					echo "<script>alert('Invalid Username/Email or password');</script>";
				}
	}
?>

<!DOCTYPE html>
<html dir="ltr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/hotel.png">
    <title>Hostel Management System</title>
    <!-- Custom CSS -->
    <link href="../dist/css/style.min.css" rel="stylesheet">

    <script type="text/javascript">
    function valid() {
    if(document.registration.password.value!= document.registration.cpassword.value){
        alert("Password and Re-Type Password Field do not match  !!");
    document.registration.cpassword.focus();
    return false;
        }
    return true;
        }
    </script>

</head>

<body>
    <div class="main-wrapper">
        <!-- ============================================================== -->
        <!-- Preloader - style you can find in spinners.css -->
        <!-- ============================================================== -->
        <div class="preloader">
            <div class="lds-ripple">
                <div class="lds-pos"></div>
                <div class="lds-pos"></div>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- Preloader - style you can find in spinners.css -->
        <!-- ============================================================== -->

        <!-- ============================================================== -->
        <!-- Login box.scss -->
        <!-- ============================================================== -->
<div class="login-box">

    <!-- LEFT -->
    <div class="left">
        <h1>Hostel Management</h1>
        <div class="typing">
            Secure • Smart • University Level System
        </div>
    </div>

    <!-- RIGHT -->
    <div class="right">
        <h3>Admin Login</h3>
        <p class="text-muted mb-4">Access your dashboard</p>

        <form method="POST">
            <div class="mb-3">
                <label>Email or Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-4">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" name="login" class="btn btn-danger btn-login w-100">
                LOGIN
            </button>

            <a href="../index.php" class="back-link text-danger">← Go Back</a>
        </form>
    </div>

</div>

<!-- CSS -->
<style>
    
/* BACKGROUND ANIMATION */
body{
    margin:0;
    height:100vh;
    font-family:'Segoe UI',sans-serif;
    background: linear-gradient(-45deg,#1e3c72,#2a5298,#ff416c,#ff4b2b);
    background-size:400% 400%;
    animation:bgMove 10s ease infinite;
    display:flex;
    justify-content:center;
    align-items:center;
}

@keyframes bgMove{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* MAIN CARD */
.login-box{
    width:900px;
    max-width:95%;
    background:rgba(255,255,255,0.18);
    backdrop-filter:blur(18px);
    border-radius:20px;
    display:flex;
    overflow:hidden;
    box-shadow:0 30px 70px rgba(0,0,0,.45);
    animation:fadeIn 1.3s ease;
}

@keyframes fadeIn{
    from{opacity:0;transform:translateY(30px);}
    to{opacity:1;transform:translateY(0);}
}

/* LEFT */
.left{
    width:50%;
    padding:60px 45px;
    color:#fff;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.left h1{
    font-size:38px;
    font-weight:800;
}

.typing{
    font-size:18px;
    margin-top:15px;
    border-right:3px solid #fff;
    white-space:nowrap;
    overflow:hidden;
    width:0;
    animation:typing 4s steps(40,end) forwards, blink .8s infinite;
}

@keyframes typing{
    to{width:100%;}
}
@keyframes blink{
    50%{border-color:transparent;}
}

/* RIGHT */
.right{
    width:50%;
    background:#fff;
    padding:50px 40px;
}

.right h3{
    font-weight:700;
    animation:slideIn 1s ease;
}

@keyframes slideIn{
    from{opacity:0;transform:translateX(40px);}
    to{opacity:1;transform:translateX(0);}
}

.form-control{
    height:50px;
    border-radius:10px;
}

.btn-login{
    height:50px;
    border-radius:10px;
    font-weight:600;
    transition:.3s;
}
.btn-login:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 25px rgba(0,0,0,.25);
}

.back-link{
    display:block;
    text-align:center;
    margin-top:20px;
}

/* MOBILE */
@media(max-width:768px){
    .login-box{flex-direction:column;}
    .left,.right{width:100%;}
    .left{text-align:center;}
}
</style>



        <!-- ============================================================== -->
        <!-- Login box.scss -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- All Required js -->
    <!-- ============================================================== -->
    <script src="../assets/libs/jquery/dist/jquery.min.js "></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="../assets/libs/popper.js/dist/umd/popper.min.js "></script>
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.min.js "></script>
    <!-- ============================================================== -->
    <!-- This page plugin js -->
    <!-- ============================================================== -->
    <script>
        $(".preloader ").fadeOut();
    </script>
</body>

</html>