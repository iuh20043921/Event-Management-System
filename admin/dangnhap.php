<?php include_once 'include/init.php';?>
<?php
 if (isset($_POST['login'])) {
     $input_email = clean($_POST['input_email']);
     $input_password= clean($_POST['input_password']);
     $logged = Users::user_account_login($input_email, $input_password);

     if($logged) {
         $session->login($logged);
         redirect_to("tongquan.php");
     } else {
         redirect_to("dangnhap.php");
         $session->message("
            <div class=\"alert alert-danger alert-dismissible fade show\" role=\"alert\">
              <strong><i class='mdi mdi-alert'></i></strong>  Nhập sai email hoặc password. Vui long nhập lại
              <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-label=\"Đóng\">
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
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="../css/signin.css" rel="stylesheet">
    <style>
        /* body {
            background: url("../admin.png") no-repeat center center fixed;
            background-color: black;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .form-signin {
            background: rgba(255, 255,255, 0.4);
        } */
        body {
            background: url("../dangnhap.png") no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        .form-signin {
            max-width: 380px;
            padding: 40px 30px;
            margin: 8% auto;
            /* background: rgba(255, 255, 255, 0.15); */
            background: transparent;
            /* backdrop-filter: blur(10px); */
            border-radius: 15px;
            box-shadow: none;
            color: #333;
        }

        .form-signin h5 {
            font-weight: 600;
            color: white;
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

        .form-signin input:focus {
            border-color: #007bff;
            box-shadow: 0 0 6px rgba(0, 123, 255, 0.5);
            background: rgba(255, 255, 255, 0.3);
        }

        .btn-danger {
            border-radius: 8px;
            padding: 10px;
            font-size: 16px;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .text-muted {
            color: #ddd !important;
            font-size: 13px;
        }
    </style>
</head>

<body class="text-center">
<form class="form-signin" action="" method="post">
    <a href="index.php"><img class="mb-4" src="../images/logo/WPMSlogo.png" width="190" ></a>
    <h5 class="h5 mb-3 font-weight-normal" style="color:white">Đăng Nhập Với Tư Cách Quản Trị Viên</h5>
    <?php
        if ($session->message()) {
            echo $session->message();
        }
    ?>
    <label for="inputEmail" class="sr-only">Địa chỉ email</label>
    <input type="text" id="inputEmail" name="input_email" class="form-control" placeholder="Email" required autofocus>

    <label for="inputPassword" class="sr-only">Mật khẩu</label>
    <input type="password" id="inputPassword" name="input_password" class="form-control" placeholder="Mật khẩu" required>

    <button class="btn btn-md btn-danger btn-block" type="submit" name="login">Đăng Nhập</button>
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
