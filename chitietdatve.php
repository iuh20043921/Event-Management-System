<?php include 'admin/include/init.php'; ?>
<?php
$id = $_GET['id'];
$blogspot = EventWedding::find_by_id($id);

if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header('Location: dangnhap.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id = (int)$_POST['id'];
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);

    // Kiểm tra dữ liệu
    if (!$event_id || !$fullname || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die('Thông tin không hợp lệ!');
    }

    // Tạo link thanh toán giả lập
    $paymentUrl = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html?amount=" . ($blogspot->ticket_price * 100) . "&orderInfo=Dat+ve+" . urlencode($blogspot->title);
    // $qrCodeUrl = "https://chart.googleapis.com/chart?chs=200x200&cht=qr&chl=" . urlencode($paymentUrl) . "&choe=UTF-8";
    $qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($paymentUrl);
    
    // Gửi mail xác nhận (cấu hình giống như bạn đã dùng với PHPMailer)
    require 'PHPMailer-master/src/PHPMailer.php';
    require 'PHPMailer-master/src/SMTP.php';
    require 'PHPMailer-master/src/Exception.php';

    $mail = new PHPMailer\PHPMailer\PHPMailer();

    try {
        $mail->CharSet = 'UTF-8';
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'ngocbinh1192810@gmail.com';
        $mail->Password = 'nort vdfg wtbm wbah';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('ngocbinh1192810@gmail.com', 'Hệ thống Đặt vé sự kiện');
        $mail->addAddress($email, $fullname);
        $mail->isHTML(true);
        $mail->Subject = 'Xác nhận đặt vé sự kiện';
        // $mail->Body    = 'Chào ' . $fullname . ',<br><br>
        //Bạn đã đặt vé thành công cho sự kiện ' . $blogspot->title . '.<br>Chúng tôi sẽ liên hệ với bạn nếu cần thêm thông tin.';
        $mail->Body = "
            Chào <strong>$fullname</strong>,<br><br>
            Bạn đã đặt vé cho sự kiện <strong>{$blogspot->title}</strong>.<br>
            Thời gian: {$blogspot->time_start} ngày " . date("d/m/Y", strtotime($blogspot->wedding_date)) . "<br>
            Địa điểm: {$blogspot->location}<br>
            Giá vé: " . number_format($blogspot->ticket_price) . " VNĐ<br><br>
            <strong>Vui lòng quét mã QR dưới đây để thanh toán:</strong><br><br>
            <img src='$qrCodeUrl' alt='QR Code Thanh Toán'><br><br>
            Xin cảm ơn bạn!
        ";
        $mail->send();
        echo 'Đặt vé thành công! Email xác nhận đã được gửi.';
    } catch (Exception $e) {
        echo 'Không thể gửi email. Lỗi: ', $mail->ErrorInfo;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Chi Tiết Sự Kiện</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans|Roboto" rel="stylesheet">
    <link rel="stylesheet" type="text/css"
          href="https://cdn.materialdesignicons.com/2.1.19/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <style>
        body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 720px;
      margin: 40px auto;
      background: white;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      padding: 30px;
    }

    .event-image {
      width: 100%;
      height: 300px;
      object-fit: cover;
      border-radius: 8px;
      margin-bottom: 20px;
    }

    h1 {
      font-size: 26px;
      margin-bottom: 10px;
      color: #333;
    }

    p {
      line-height: 1.6;
      color: #444;
      margin-bottom: 25px;
    }

    form {
      margin-top: 10px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
      color: #444;
    }

    input[type="text"],
    input[type="email"] {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
      margin-bottom: 20px;
      font-size: 15px;
    }

    button[type="submit"] {
      background-color: #dc3545;
      color: white;
      padding: 12px 24px;
      font-size: 16px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s;
    }

    button[type="submit"]:hover {
      background-color: #c82333;
    }
    </style>
</head>
<body>

<?php include 'include/nav.php'; ?>

<div class="container">
    &nbsp;
    <!-- <h1><?= $blogspot->title; ?></h1>
    <img src="admin/<?= $blogspot->preview_image_picture(); ?>" alt="Ảnh sự kiện" style="max-width: 100%; height: auto;">
    <p><?= $blogspot->description; ?></p> -->

    <h1><?= $blogspot->title; ?></h1>

    <img src="admin/<?= $blogspot->preview_image_picture(); ?>" alt="Ảnh sự kiện" class="event-image">

    <p><strong>Ngày tổ chức:</strong> <?= date("d/m/Y", strtotime($blogspot->wedding_date)); ?></p>
    <p><strong>Thời gian bắt đầu:</strong> <?= $blogspot->time_start; ?></p>
    <p><strong>Địa điểm:</strong> <?= $blogspot->location; ?></p>
    <p><strong>Giá vé:</strong> <?= number_format($blogspot->ticket_price); ?> VNĐ</p>
    <p><?= nl2br($blogspot->description); ?></p>

    <hr>

    <form action="chitietdatve.php?id=<?= $blogspot->id; ?>" method="POST">
        <input type="hidden" name="id" value="<?= $blogspot->id; ?>">
        <label>Họ tên:</label><br>
        <input type="text" name="fullname" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <button type="submit">Xác nhận đặt vé</button>
    </form>
</div>
<!-- <div class="container">

    <div class="row">

        <div class="col-md-12 p-0" style="margin-bottom: 20px;"> 
            <h3 class="h5 text-uppercase text-center text-muted mt-4">Sự kiện</h3>
            <h2 class="h2 text-uppercase text-center mb-4"><?= $blogspot->wedding_type; ?></h2>
            <div class="text-center">
                <img src="admin/<?= $blogspot->preview_image_picture(); ?>" class="img-fluid rounded-circle" style="width:270px;height:250px;" alt="">
            </div>
            <h5 class="h5 text-uppercase text-center mt-3"><?= $blogspot->title; ?></h5>
            <div class="font-weight-light text-center mb-3" style="font-size:16px;"><?= $blogspot->location; ?></div>
            <p class="text-center"><?= $blogspot->description; ?></p> -->

        <!-- </div>end of col-md-8 p-0 pl-3 -->
    <!-- </div> -->
<!-- </div>end of container -->



<!-- Optional JavaScript -->
<!-- jQuery first, then Popper.js, then Bootstrap JS -->
<script src="js/jquery-3.2.1.slim.min.js"></script>
<script src="js/jquery.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/bootstrap-datepicker.min.js"></script>

<script>

    $(document).ready(function () {
        $('#wedding_date').datepicker();
    });
</script>
</body>
</html>