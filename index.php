<?php
    session_start();
    include('includes/dbconn.php');
    if(isset($_POST['login']))
    {
    $email=$_POST['email'];
    $password=$_POST['password'];
    $password = md5($password);
    $stmt=$mysqli->prepare("SELECT email,password,id FROM userregistration WHERE email=? and password=? ");
        $stmt->bind_param('ss',$email,$password);
        $stmt->execute();
        $stmt -> bind_result($email,$password,$id);
        $rs=$stmt->fetch();
         $stmt->close();
        $_SESSION['id']=$id;
        $_SESSION['login']=$email;
        $uip=$_SERVER['REMOTE_ADDR'];
        $ldate=date('d/m/Y h:i:s', time());
         if($rs){
            $uid=$_SESSION['id'];
            $uemail=$_SESSION['login'];
        $ip=$_SERVER['REMOTE_ADDR'];
        $geopluginURL='http://www.geoplugin.net/php.gp?ip='.$ip;
        $addrDetailsArr = unserialize(file_get_contents($geopluginURL));
        $city = $addrDetailsArr['geoplugin_city'];
        $country = $addrDetailsArr['geoplugin_countryName'];
        $log="insert into userLog(userId,userEmail,userIp,city,country) values('$uid','$uemail','$ip','$city','$country')";
        $mysqli->query($log);
        if($log){
            header("location:student/dashboard.php");
                 }
        } else {
            echo "<script>alert('Sorry, Invalid Username/Email or Password!');</script>";
               }
   }
?>
<!-- By Netgoplus - Netgoplus.com -->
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
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/hotel.png">
    <title>Hostel Management System</title>
    <!-- Custom CSS -->
    <link href="dist/css/style.min.css" rel="stylesheet">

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

<!-- By Netgoplus - Netgoplus.com -->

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
        <!-- By Netgoplus - Netgoplus.com -->
        <!-- ============================================================== -->
        <!-- Login box.scss -->
        <!-- ============================================================== -->
        <div class="login-box">

    <!-- LEFT IMAGE -->
    <div class="left-img">
       <img src="assets/images/111.jpg" class="big-avatar" alt="Student Avatar">
    </div>

    <!-- RIGHT FORM -->
    <div class="right-form">
        <div class="text-center mb-4">
            <img src="assets/images/users/user-icn.png" width="70">
        </div>

        <h3 class="text-center">Student Login</h3>
        <p class="text-center text-muted mb-4">Login to your hostel account</p>

        <form method="POST">
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>

            <div class="mb-4">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>

            <button type="submit" name="login" class="btn btn-login w-100">
                LOGIN
            </button>

            <a href="admin/index.php" class="switch-link">
                Go to Admin Panel →
            </a>
        </form>
    </div>

</div>

<style>
/* BACKGROUND */
/* BODY + BACKGROUND */
body{
    margin:0;
    height:100vh;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(-45deg,#1e3c72,#2a5298,#ff416c,#ff4b2b);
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

/* CARD */
.login-box{
    width:850px; /* slightly smaller */
    max-width:95%;
    background:rgba(255,255,255,0.22);
    backdrop-filter:blur(18px);
    border-radius:22px;
    display:flex;
    overflow:hidden;
    box-shadow:0 30px 70px rgba(0,0,0,.45);
    animation:fadeIn 1.2s ease;
}
@keyframes fadeIn{
    from{opacity:0;transform:translateY(30px);}
    to{opacity:1;transform:translateY(0);}
}

/* LEFT PANEL – BIG AVATAR */
.left-img{
    width:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg, rgba(30,60,114,0.6), rgba(255,65,108,0.6));
    border-radius:22px 0 0 22px;
    overflow:hidden;
    position:relative;

    /* subtle reveal animation */
    animation:leftReveal 1.5s ease forwards;
}
@keyframes leftReveal{
    from{opacity:0; transform:scale(1.05);}
    to{opacity:1; transform:scale(1);}
}

/* BIG AVATAR IMAGE */
.left-img img{
    width:90%;
    max-width:320px;
    animation:none;
    border-radius:50%; /* optional round look */
    box-shadow:0 15px 30px rgba(0,0,0,0.3);
}
@keyframes float{
    0%,100%{ transform:translateY(0) rotate(0deg);}
    50%{ transform:translateY(-12px) rotate(3deg);}
}

/* RIGHT FORM */
.right-form{
    width:50%;
    background:#fff;
    padding:35px 30px; 
}
.right-form h3{
    font-weight:700;
}

/* INPUT */
.form-control{
    height:42px; 
    border-radius:10px;
    transition:.3s;
}
.form-control:focus{
    border-color:#ff416c;
    box-shadow:0 0 0 .15rem rgba(255,65,108,.35);
}

/* BUTTON */
.btn-login{
    height:42px; 
    border-radius:10px;
    font-weight:600;
    background:linear-gradient(135deg,#ff416c,#ff4b2b);
    border:none;
    transition:.3s;
}
.btn-login:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(255,75,43,.5);
    color:white;
}

/* LINK */
.switch-link{
    display:block;
    text-align:center;
    margin-top:18px;
    color:#ff416c;
    font-weight:500;
    text-decoration:none;
}

/* MOBILE */
@media(max-width:768px){
    .login-box{flex-direction:column;}
    .left-img,.right-form{width:100%;}
    .left-img{
        border-radius:22px 22px 0 0;
        padding:20px 0;
    }
    .left-img img{
        width:70%;
        max-width:220px;
    }
}

</style>

        <!-- By Netgoplus - Netgoplus.com -->
        <!-- ============================================================== -->
        <!-- Login box.scss -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- All Required js -->
    <!-- ============================================================== -->
    <script src="assets/libs/jquery/dist/jquery.min.js "></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="assets/libs/popper.js/dist/umd/popper.min.js "></script>
    <script src="assets/libs/bootstrap/dist/js/bootstrap.min.js "></script>
    <!-- ============================================================== -->
    <!-- This page plugin js -->
    <!-- ============================================================== -->
    <script>
        $(".preloader ").fadeOut();
    </script>
</body>

</html>