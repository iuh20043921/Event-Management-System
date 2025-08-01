<?php include_once 'admin/include/init.php'; ?>
<?php
$accounts = new Accounts();
$account_details = new Account_Details();
$error = '';

if (isset($_POST['register'])) {
    $user_firstname = clean($_POST['user_firstname']);
    $user_lastname = clean($_POST['user_lastname']);
    $user_email = clean($_POST['user_email']);
    $user_phone = clean($_POST['user_phone']);
    $user_password = clean($_POST['user_password']); // Không mã hóa

    if (
        empty($user_firstname) ||
        empty($user_lastname) ||
        empty($user_email) ||
        empty($user_phone) ||
        empty($user_password)
    ) {
        $error = "Vui lòng nhập đầy đủ thông tin.";
    } elseif (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email không hợp lệ.";
    } elseif ($accounts->email_exists($user_email)) {
        $error = "Email đã được sử dụng.";
    } else {
        $account_details->firstname = $user_firstname;
        $account_details->lastname = $user_lastname;
        $account_details->phone = $user_phone;
        $account_details->status = "active";
        $account_details->datetime_created = date("Y-m-d H:i:s");

        if ($account_details->save()) {
            $user_id = mysqli_insert_id($db->connection);
            $account_details->user_id = $user_id;
            $account_details->update();

            $accounts->user_id = $user_id;
            $accounts->user_email = $user_email;
            $accounts->user_password = $user_password; // Không mã hóa

            if ($accounts->save()) {
                $session->login($accounts);
                redirect_to("index.php");
            }
        }

        $error = "Đăng ký thất bại. Vui lòng thử lại.";
    }
}
?>

<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Đăng Ký</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* body {
            background: url("dangnhap.png");
            background-size: cover;
        }
        .form-signin {
            background: rgba(255, 255,255, 0.8);
            padding: 30px;
            border-radius: 10px;
            max-width: 420px;
            margin: 60px auto;
            text-align: center;
        }
        .form-signin img {
            display: block;
            margin: 0 auto 20px;
        }

        .form-signin h3 {
            margin-bottom: 25px;
            font-weight: bold;
            color: #333;
        }

        .form-signin input {
            text-align: left;
        }

        .form-signin a {
            color: #007bff;
        } */
        body {
            background: url("dangnhap.png") no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-signin {
            /* backdrop-filter: blur(12px); */
            /* background: rgba(0, 0, 0, 0.5); */
            background: transparent;
            padding: 40px;
            border-radius: 15px;
            max-width: 420px;
            margin: 80px auto;
            text-align: center;
            color: white;
            /* box-shadow: 0 0 20px rgba(0,0,0,0.6); */
            box-shadow: none;
        }

        .form-signin input:focus {
            background: rgba(255, 255, 255, 0.3);  /* mờ hơn khi focus */
            outline: none;
            box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.5); /* viền mờ trắng nhẹ */
            color: white;
        }

        .form-signin img {
            display: block;
            margin: 0 auto 20px;
        }

        .form-signin h3 {
            margin-bottom: 25px;
            font-weight: bold;
            color: white;
            font-size: 24px;
        }

        .form-signin input {
            text-align: left;
            margin-bottom: 15px;
            border-radius: 25px;
            border: none;
            padding: 12px 20px;
            width: 100%;
            background: rgba(255, 255, 255, 0.25);
            color: white;
            font-size: 15px;
            position: relative;
        }

        .form-signin input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .form-group {
            position: relative;
        }

        .form-signin .form-control-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: white;
            pointer-events: none;
        }

        .form-signin .btn {
            border-radius: 25px;
            font-weight: bold;
            font-size: 16px;
            padding: 12px;
            width: 100%;
        }

        .form-signin a {
            color: #00bfff;
            text-decoration: none;
        }

        .form-signin a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <form class="form-signin" method="post">
        <a href="index.php"><img class="mb-4" src="images/logo/WPMSlogo.png" width="180"></a>
        <h3 class="mb-3">Tạo Tài Khoản</h3>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <div class="form-group">
            <span class="form-control-icon"><i class="mdi mdi-account"></i></span>
            <input type="text" name="user_firstname" class="form-control mb-2" placeholder="Họ" required>
        </div>
        <div class="form-group">
            <span class="form-control-icon"><i class="mdi mdi-lock"></i></span>
            <input type="text" name="user_lastname" class="form-control mb-2" placeholder="Tên" required>
        </div>
        <div class="form-group">
            <span class="form-control-icon"><i class="mdi mdi-account"></i></span>
            <input type="text" name="user_email" class="form-control mb-2" placeholder="Email" required>
        </div>
        <div class="form-group">
            <span class="form-control-icon"><i class="mdi mdi-lock"></i></span>
            <input type="text" name="user_phone" class="form-control mb-2" placeholder="Số điện thoại" required>
        </div>
        <div class="form-group">
            <span class="form-control-icon"><i class="mdi mdi-lock"></i></span>
            <input type="password" name="user_password" class="form-control mb-3" placeholder="Mật khẩu" required>
        </div>

        <button class="btn btn-lg btn-success btn-block" type="submit" name="register">Đăng Ký</button>

        <div class="mt-3">
            <span>Đã có tài khoản? </span><a href="dangnhap.php">Đăng nhập</a>
        </div>
    </form>
</body>
</html>
