<?php include 'admin/include/init.php'; ?>
<?php
    $count = 0;
    $error = '';
    $user_firstname = $user_lastname = $user_password = $user_email = $wedding_date = '';

    $account_details = new Account_Details();
    $accounts = new Accounts();
    $booking = new Booking();
    $category = Category::find_all();
    $blogEvent = EventWedding::getEventBlogs();

    if (isset($_SESSION['user_id'])) {
        // Lấy thông tin từ account_details
        $details = Account_Details::find_by_user_id($_SESSION['user_id']);
    
        // Lấy thông tin từ accounts
        $account = Accounts::find_by_user_id($_SESSION['user_id']);
    
        if ($details) {
            $user_firstname = $details->firstname;
            $user_lastname = $details->lastname;
            $user_phone = $details->phone;
        }
    
        if ($account) {
            $user_email = $account->user_email;
        }
    }

    if (isset($_POST['register'])) {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            redirect_to("dangnhap.php");
            exit();
        }
        $user_firstname = clean($_POST['user_firstname']);
        $user_lastname = clean($_POST['user_lastname']);
        $user_email = clean($_POST['user_email']);
        $user_phone = clean($_POST['user_phone']);
        $wedding_date_input = clean($_POST['wedding_date']);

        $date_obj = DateTime::createFromFormat('m/d/Y', $wedding_date_input);
        if ($date_obj) {
            $wedding_date = $date_obj->format('Y-m-d');
        } else {
            $wedding_date = null;
        }
        $checkdate = $booking->check_wedding_date($wedding_date);

        if ($checkdate) {
            redirect_to("index.php");
            $session->message("
            <div class=\"alert alert-warning alert-dismissible fade show\" role=\"alert\">
              <strong><i class='mdi mdi-alert'></i></strong>  Lịch sự kiện bạn nhập đã được đặt trước. Vui lòng chọn ngày khác!
              <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-label=\"Đóng\">
                <span aria-hidden=\"true\">&times;</span>
              </button>
            </div>");
            die();
        }

        if (empty($user_firstname) ||
            empty($user_phone) ||
            empty($user_email) ||
            empty($user_lastname) ||
            empty($wedding_date)) {
            redirect_to("index.php");
            $session->message("
            <div class=\"alert alert-warning alert-dismissible fade show\" role=\"alert\">
              <strong><i class='mdi mdi-alert'></i></strong>  Vui lòng điền đầy đủ thông tin.
              <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-label=\"Đóng\">
                <span aria-hidden=\"true\">&times;</span>
              </button>
            </div>");
            die();
        }

        if (!filter_var($user_email, FILTER_VALIDATE_EMAIL)){
            redirect_to("index.php");
            $session->message("
            <div class=\"alert alert-warning alert-dismissible fade show\" role=\"alert\">
              <strong><i class='mdi mdi-alert'></i></strong>  Email không hợp lệ.
              <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-label=\"Đóng\">
                <span aria-hidden=\"true\">&times;</span>
              </button>
            </div>");
            die();

        }

        if (!isset($_SESSION['user_id']) && $accounts->email_exists($user_email)) {
            redirect_to("index.php");
            $session->message("
            <div class=\"alert alert-warning alert-dismissible fade show\" role=\"alert\">
              <strong><i class='mdi mdi-alert'></i></strong>  Email đã tồn tại.
              <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-label=\"Đóng\">
                <span aria-hidden=\"true\">&times;</span>
              </button>
            </div>");
            die();
        } else {
            if ($error == '') {
                $count = $count + 1;
                $account_details->firstname = $user_firstname;
                $account_details->lastname = $user_lastname;
                $account_details->status = 'pending';
                $account_details->datetime_created  = date("y-m-d h:m:i");
                $account_details->phone= $user_phone;
                if ($account_details->save()) {
                    $account_details->user_id = mysqli_insert_id($db->connection);

                    if($account_details->update()) {
                        $accounts->user_id = $account_details->user_id;
                        $accounts->user_email= $user_email;

                        require 'PHPMailer-master/src/Exception.php';
                        require 'PHPMailer-master/src/PHPMailer.php';
                        require 'PHPMailer-master/src/SMTP.php';

                        $mail = new PHPMailer\PHPMailer\PHPMailer();

                         if($accounts->save()) {
                             $booking->user_id = $accounts->user_id;
                             $booking->user_email = $user_email;
                             $booking->wedding_date =  $wedding_date;
                             $booking->save();
                             // Gửi email xác nhận sau khi đăng ký thành công
                            try {
                                $mail->CharSet = 'UTF-8';
                                // Cấu hình máy chủ email
                                $mail->isSMTP();
                                $mail->Host = 'smtp.gmail.com'; // Thay thế với máy chủ SMTP của bạn
                                $mail->SMTPAuth = true;
                                $mail->Username = 'ngocbinh1192810@gmail.com'; // Thay thế với email của bạn
                                $mail->Password = 'nort vdfg wtbm wbah'; // Thay thế với mật khẩu email của bạn
                                $mail->SMTPSecure = 'tls';
                                $mail->Port = 587;

                                // Người gửi và người nhận
                                $mail->setFrom('ngocbinh1192810@gmail.com', 'Kế Hoạch Sự Kiện Của Bạn');
                                $mail->addAddress($user_email, $user_firstname . ' ' . $user_lastname); // Người nhận là người đăng ký

                                // Nội dung email
                                $mail->isHTML(true);
                                $subject = 'Xác nhận đăng ký sự kiện';
                                $mail->Subject = mb_encode_mimeheader($subject, 'UTF-8');
                                $mail->Body    = 'Cảm ơn bạn đã đăng ký sự kiện với chúng tôi. Chúng tôi đã nhận được thông tin của bạn và sẽ liên hệ với bạn sớm trước ngày tổ chức: ' . $wedding_date;

                                // Gửi email
                                $mail->send();
                                echo 'Email xác nhận đã được gửi.';
                            } catch (Exception $e) {
                                echo "Không thể gửi email. Lỗi: {$mail->ErrorInfo}";
                            }
                             redirect_to("camon.php");
                         }
                    }
                }
            }
        }
    }
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Trang chủ</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans|Roboto" rel="stylesheet">
    <link rel="stylesheet" type="text/css"
          href="https://cdn.materialdesignicons.com/2.1.19/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .alert {
            font-size: 12px;
        }
        .error {
            background-color: #F2DEDE;
        }
        .alert.alert-danger.text-center {
            font-size: 16px;
        }
        .mdi.mdi-alert-circle.mr-3 {
            font-size: 16px;
        }

        .bgact{
                /* background: rgba(255, 255,255, 0.4); */
                background: rgb(14 14 14 / 49%);
                padding: 15px;
        }
    </style>
</head>
<body>
<?php include 'include/nav.php'; ?>

<div class="container-fluid">
    <div class="row justify-content-md-center">
        <div class="hero">
            <div class="row justify-content-md-center">
                <div class="col col-lg-3">
                </div>
                <div class="col col-lg-5" style="margin-top: 10%;">
                    
                    <?php
                        if ($session->message()) {
                            echo $session->message();
                        }
                    ?>
                    <form class="bgact" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                    <h2 class="text-center hero-lead">Lên kế hoạch sự kiện tại đây</h2>
                    <p class="lead text-center" style="color:white;">Bắt đầu bằng cách điền vào biểu mẫu</p>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <input type="text" class="form-control" name="user_firstname" value="<?= htmlspecialchars($user_firstname); ?>" placeholder="Họ" id="user_firstname" required>
                            </div>
                            <div class="form-group col-md-6">
                                <input type="text" id="user_lastname" class="form-control" name="user_lastname" value="<?= htmlspecialchars($user_lastname); ?>" placeholder="Tên" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" name="user_email" id="user_email" value="<?= htmlspecialchars($user_email); ?>" placeholder="Email" required>
                        </div>
                        <div class="form-group">
                            <input type="text" aria-describedby="phoneHelpBlock" class="form-control" name="user_phone" id="user_phone" placeholder="Số điện thoại">
                        </div>
                        <div class="form-row">
                            <div class="input-group col-md-5">
                                <input type="text" class="form-control" name="wedding_date" data-provide="datepicker" id="wedding_date"
                                       placeholder="Ngày tổ chức">
                                <div class="input-group-append">
                                    <span class="input-group-text" style="background: white;"><i
                                                style="font-size: 20px;color:#19b5bc;" class="mdi mdi-calendar-check"
                                                id="review" aria-hidden="true"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-3">
                            <!-- <p style="font-size: 11px;color:white;">By clicking "Sign Up" you agree to WPMS's <a
                                        href="" title="" style="color: #b81717;font-weight: bold;">Terms of Use</a></p> -->
                            <button type="submit" name="register" class="btn btn-danger btn-sm text-uppercase fb"
                                    style="margin-top: -5px;">Đăng ký
                            </button>
                        </div>
                    </form>
                </div>
                <div class="col col-lg-3">
                </div>
            </div>
        </div><!-- end of hero -->
    </div> <!-- end of row justify-content-md-center -->
</div><!-- end of container-fluid  -->

<div class="container-fluid custom-container">
    <div class="row">
        <div class="col-lg-12">
            <!-- <h3 class="h5 text-uppercase text-center text-muted mt-4">Wedding</h3> -->
            <hr>
            <h2 class="h2 text-uppercase text-center mb-4">Gói sự kiện của chúng tôi</h2>

            <?php foreach ($category as $category_row) : ?>
                <div class="pricing">
                    <ul class="list-group list-unstyled">
                        <li class="list-group-item text-center text-uppercase"><?= $category_row->wedding_type; ?></li>
                        <li><img src="admin/<?= $category_row->preview_image_picture(); ?>" class="img-fluid" alt=""></li>
                        <li class="list-group-item text-center"><b>GÓI NÀY BAO GỒM:</b></li>
                        <?php $feature = Features::find_by_feature_all($category_row->id); ?>
                            <?php foreach ($feature as $feature_item) : ?>
                                <li class="list-group-item"><?= $feature_item->title; ?></li>
                            <?php endforeach; ?>
                        <li class="list-group-item font-weight-bold">Giá: <?= number_format($category_row->price); ?> VNĐ
                         </li>
                        <li class="list-group-item font-weight-bold">
                            <a href="chitietgoisukien.php?id=<?= $category_row->id; ?>" class="btn btn-custom">Xem chi tiết</a>
                        </li>
                    </ul>
                </div>
             <?php endforeach; ?>
        </div><!-- end of col-lg-12 -->
    </div><!-- end of row -->
</div><!-- end of container-fluid -->

<!-- <div class="container">
    <div class="row">
        <div class="col-lg-12">
            <h2 class="h2 text-uppercase text-center mb-3">Cảm hứng sự kiện mới nhất</h2>
            <h6 class="h6 text-uppercase text-center text-muted mb-3">Khám phá ý tưởng, mẹo và bài viết truyền cảm hứng cho sự kiện của bạn.</h6>

            <div class="card-columns">

                <?php foreach($blogEvent as $blog_item) : ?>
                   <div class="card">
                    <img class="card-img-top" src="admin/<?= $blog_item->preview_image_picture(); ?>" alt="Card image cap">
                        <div class="card-body">
                            <a href="wedding_details.php?id=<?= $blog_item->id; ?>" class="btn-stamp">
                                <h6 class="card-title mt-0 mb-0 text-center font-weight-bold font-custom text-uppercase"><?= $blog_item->title; ?></h6>
                                <p class="card-text mt-0 mb-0 text-center color_gray">Sự kiện <?= $blog_item->wedding_type; ?></p>
                                <p class="card-text mt-0 mb-0 text-center color_light text-capitalize"><i class="mdi mdi-map-marker"></i>
                                    <?= $blog_item->location; ?></p>
                            </a>
                        </div>
                    </div> 
                <?php endforeach; ?>

                <a href="real-weddings.php" class="btn btn-lg btn-block btn-explore">KHÁM PHÁ THÊM</a>
            </div> -->
        <!-- </div>end of col-lg-12 -->
    <!-- </div>end of row -->
<!-- </div>end of container -->

<section style="padding: 40px 0; background-color: #f3f3f3;">
  <div style="max-width: 1420px; margin: 0 auto; padding: 0 20px;">
    <h2 style="text-align: center; font-size: 32px; font-weight: bold; margin-bottom: 40px;">Sự kiện nổi bật</h2>

    <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
      <?php $maxItems = 4;
            $count = 0;
            foreach ($blogEvent as $blog_item):
                if ($count >= $maxItems) break;
                $count++; 
      ?>
        <div style="background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); width: 100%; max-width: 330px; overflow: hidden; display: flex; flex-direction: column;">
            <img src="admin/<?= $blog_item->preview_image_picture(); ?>" alt="Card image cap" style="width: 100%; height: 200px; object-fit: cover;">
            <div style="padding: 20px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                <h3 style="font-size: 20px; font-weight: bold; margin-bottom: 10px;">
                    <?= $blog_item->title; ?>
                </h3>
                <p style="color: #555; margin-bottom: 20px;">
                    <?= $blog_item->description; ?>
                </p>
                </div>
                <div style="text-align: center; margin-top: auto;">
                <a href="chitietdatve.php?id=<?= $blog_item->id; ?>" style="display: inline-block; background-color: #dc3545; color: white; padding: 10px 16px; border-radius: 8px; text-decoration: none;">Đặt vé</a>
                </div>
            </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align: center; margin-top: 30px;">
        <a href="datve.php" style="padding: 10px 20px; background-color: #007bff; color: white; border-radius: 8px; text-decoration: none;">Xem thêm</a> 
    </div>
  </div>
</section>




<div class="container-fluid" style="width: 100%;background: white;margin-top: 50px;padding-bottom: 20px;">
    <div class="row">
        <div class="col-lg-6">
            <div class="row img-control">
                <div class="col-md-1"></div>
                <div class="col-md-2">
                    <img src="DESIGN/checklist-ea253352239433deb24f2ed8ae110aac1840ff8fa5df43967027e880b5f5385b.svg"
                         alt="">
                    <div class="font-custom">Danh sách cần làm</div>
                </div>
                <div class="col-md-2">
                    <img src="DESIGN/seating-chart-084bbdaabe84a638edf344224d7a92b1bc792db53c5fcf7ab16fcd5a6109ff79.svg"
                         alt="">
                    <div class="font-custom">Sơ đồ chỗ ngồi</div>
                </div>
                <div class="col-md-2">
                    <img src="DESIGN/guest-list-eaaf9277c60be7449e41e2f72f358ae3c94c1b31726b894e064498a9536cac9a.svg"
                         alt="">
                    <div class="font-custom">Danh sách khách mời</div>
                </div>
                <div class="col-md-2">
                    <img src="DESIGN/budget-6eca6d3898f15dd5682ce3664d8d9ff9bdd271db03857ba8a99e90b9181db46c.svg"
                         alt="">
                    <div class="font-custom">Ngân sách</div>
                </div>
                <div class="col-md-2">
                    <img src="DESIGN/vendor-manager-102fbe8fdbab3e176a6d29bd05c6f26dcd35cfa0f55ff50b1bfd9e70c8fdcdda.svg"
                         alt="">
                    <div class="font-custom">Quản lý nhà cung cấp</div>
                </div>

            </div>
                <h1 class="h1 text-center mt-4">Hoàn thành các công việc trong danh sách để chuẩn bị cho sự kiện trọng đại của bạn!</h1>
                <p class="lead text-muted text-center ml-5" style="font-size: 14px;">Giảm căng thẳng khi lên kế hoạch</p>
        </div>
        <div class="col-lg-6">
    <div class="feature p-3 bg-light rounded shadow-sm">
        <h5 class="mb-3 text-center font-weight-bold">Việc cần làm sớm</h5>
        <ul class="list-group list-group-flush">
        <li class="list-group-item d-flex align-items-center">
            <input type="checkbox" class="mr-2"> Gửi thông báo tổ chức sự kiện <span class="badge badge-danger ml-auto">Quá hạn</span>
        </li>
        <li class="list-group-item d-flex align-items-center">
            <input type="checkbox" class="mr-2"> Lên kế hoạch chương trình <span class="badge badge-warning ml-auto">Hôm nay</span>
        </li>
        <li class="list-group-item d-flex align-items-center">
            <input type="checkbox" class="mr-2"> Đặt địa điểm tổ chức <span class="badge badge-secondary ml-auto">Ngày mai</span>
        </li>
        <li class="list-group-item d-flex align-items-center">
            <input type="checkbox" class="mr-2"> Chuẩn bị tài liệu sự kiện <span class="badge badge-light ml-auto">15/05</span>
        </li>
        <li class="list-group-item d-flex align-items-center">
            <input type="checkbox" class="mr-2"> Lập danh sách khách mời <span class="badge badge-warning ml-auto">Hôm nay</span>
        </li>
        <li class="list-group-item d-flex align-items-center">
            <input type="checkbox" class="mr-2"> Xác nhận nghệ sĩ tham gia <span class="badge badge-light ml-auto">10/06</span>
        </li>
        <li class="list-group-item d-flex align-items-center">
            <input type="checkbox" class="mr-2"> Chọn ngày tổ chức <span class="badge badge-light ml-auto">20/06</span>
        </li>
        </ul>
    </div>
    </div>

    </div>
</div>


<footer class="pt-3">
    <div class="row">
        <div class="col-12 col-md">
            <div class="text-center">
                <small class="d-block mb-3 text-muted">&copy; <?php echo date('Y')?> - 20043921_Nguyễn Ngọc Bình & 20039261_Trần Hoàng Gia Khánh - Công nghệ mới trong phát triển ứng dụng CNTT</small>
            </div>
        </div>
    </div>
</footer>

<!-- Optional JavaScript -->
<!-- jQuery first, then Popper.js, then Bootstrap JS -->
<script src="js/jquery-3.2.1.slim.min.js"></script>
<script src="js/jquery.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/bootstrap-datepicker.min.js"></script>
<script src="js/savy.js"></script>
<script>

    $(document).ready(function () {
        $('#wedding_date').datepicker();
    <?php
        if($count == 0) {
    ?>
        $('#user_firstname').savy('load');
        $('#user_lastname').savy('load');
        $('#user_email').savy('load');
        $('#user_phone').savy('load');
        $('#wedding_date').savy('load');
    <?php } else { ?>
        $('#user_firstname').savy('destroy');
        $('#user_email').savy('destroy');
        $('#user_lastname').savy('destroy');
        $('#user_phone').savy('destroy');
        $('#wedding_date').savy('destroy');
    <?php } ?>
    });
</script>
</body>
</html>