<?php
include_once 'admin/include/init.php';
?>
<?php
 if (isset($_POST['login'])) {
     $input_email = clean($_POST['input_email']);
     $input_password= clean($_POST['input_password']);
     $logged = Accounts::login_user($input_email, $input_password);

     if($logged) {
         $session->login($logged);
         redirect_to("index.php");
     } else {
         redirect_to("dangnhap.php");
         $session->message("
            <div class=\"alert alert-danger alert-dismissible fade show\" role=\"alert\">
              <strong><i class='mdi mdi-alert'></i></strong>  Email hoặc mật khẩu không hợp lệ. Vui lòng thử lại!
              <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-label=\"Close\">
                <span aria-hidden=\"true\">&times;</span>
              </button>
            </div>");
     }
 }
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Đăng Nhập</title>

    <!-- Bootstrap core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/signin.css" rel="stylesheet">
    <style>
        /* body {
            background: url("dangnhap.png");
            background-color: black;
            background-size: 100%;
        }
        
        .form-signin {
            /* background: rgba(255, 255,255, 0.4);
            background: rgba(255, 255, 255, 0.15);  
            backdrop-filter: blur(10px);            
            -webkit-backdrop-filter: blur(10px);   
            border-radius: 10px;
            padding: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        } */
         body {
        background: url("dangnhap.png") no-repeat center center fixed;
        background-size: cover;
        font-family: 'Segoe UI', sans-serif;
        }

        .form-signin {
            max-width: 420px;
            margin: auto;
            padding: 40px 30px;
            /* background: rgba(255, 255, 255, 0.15); */
            background: transparent;
            /* backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px); */
            border-radius: 20px;
            /* border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25); */
            border: none;
            box-shadow: none;
            color: white;
            text-align: left;
        }

        .form-signin h3 {
            color: white;
            text-align: center;
            margin-bottom: 30px;
            font-size: 26px;
            font-weight: 600;
        }

        .form-signin input[type="text"],
        .form-signin input[type="password"] {
            width: 100%;
            padding: 14px 20px 14px 45px;
            border: none;
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.25);
            color: white;
            margin-bottom: 20px;
            position: relative;
        }

        .form-signin input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .form-signin .form-control-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: white;
            pointer-events: none;
        }

        .form-group {
            position: relative;
        }

        .form-signin button {
            width: 100%;
            padding: 14px;
            border-radius: 30px;
            border: none;
            background: white;
            color: black;
            font-weight: bold;
            font-size: 16px;
            transition: 0.3s;
        }

        .form-signin button:hover {
            background: #e0e0e0;
        }

        .form-signin a {
            color: white;
        }

        .form-signin .mt-2, .form-signin .mt-3 {
            text-align: center;
            color: white;
            font-size: 14px;
        }

        .form-signin img {
            display: block;
            margin: 0 auto 20px;
        }

        .form-signin p{
            text-align: center;
        }

        .text-danger, .text-primary {
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>

<body class="text-center">
<form class="form-signin" action="dangnhap.php" method="post">
    <a href="index.php"><img class="mb-4" src="images/logo/WPMSlogo.png" width="190" ></a>
    <h3 class="h3 mb-3 font-weight-normal">Đăng Nhập Tài Khoản Của Bạn</h3>
    <?php
        if ($session->message()) {
            echo $session->message();
        }
    ?>
    <!-- <label for="inputEmail" class="sr-only">Email address</label>
    <input type="text" id="inputEmail" name="input_email" class="form-control" placeholder="Email" required autofocus>

    <label for="inputPassword" class="sr-only">Password</label>
    <input type="password" id="inputPassword" name="input_password" class="form-control" placeholder="Mật khẩu" required> -->
    <div class="form-group">
        <span class="form-control-icon"><i class="mdi mdi-account"></i></span>
        <input type="text" id="inputEmail" name="input_email" class="form-control" placeholder="Email" required>
    </div>
    <div class="form-group">
        <span class="form-control-icon"><i class="mdi mdi-lock"></i></span>
        <input type="password" id="inputPassword" name="input_password" class="form-control" placeholder="Mật khẩu" required>
    </div>

    <!-- <div class="checkbox mb-1">
        <label>
            <input type="checkbox" value="remember-me" name="remember"> 
        </label>
    </div> -->
    <button class="btn btn-lg btn-success btn-block" type="submit" name="login">Đăng Nhập</button>
    <div class="mt-3">
        <a href="quenmatkhau.php" class="text-danger">Quên mật khẩu?</a>
    </div>

    <div class="mt-2">
        <span>Chưa có tài khoản? </span><a href="dangky.php" class="text-primary">Đăng ký ngay</a>
    </div>
    <p class="mt-5 mb-3 text-muted">&copy; <?php echo date('Y')?></p>
</form>
<script src="js/jquery-3.2.1.slim.min.js"></script>
<script src="js/jquery.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script>
    $('.your-checkbox').prop('indeterminate', true);
</script>
</body>
</html>
