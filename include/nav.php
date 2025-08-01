
<?php
include_once 'admin/include/init.php';

$logged_in_user = null;

if (isset($_SESSION['user_id'])) {
    $logged_in_user = Account_Details::find_by_user_id($_SESSION['user_id']);
}
?>
<nav class="navbar navbar-expand-lg navbar-light fixed-top bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php"><img src="images/logo/WPMSlogo.png" alt=""></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Trang chủ <span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="goisukien.php">Gói Sự Kiện</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="datve.php">Sự Kiện</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="anh.php">Thư viện ảnh</a></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="lienhe.php">Liên hệ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="vechungtoi.php">Về chúng tôi</a>
                </li>
            </ul>
            <!-- <div class="form-inline mr-2">
                <a class="mr-2" href="submit">
                    <i class="mdi mdi-star-outline" id="review" aria-hidden="true"></i> Write a review</a>
               <a class="btn btn-sm my-2 my-sm-0" href="login.php" data-toggle="modal" data-target="#loginModal">
                <a class="btn btn-sm my-2 my-sm-0" href="admin/login.php"><i class="mdi mdi-star-outline" id="review" aria-hidden="true"></i>
                    Quản trị viên
                </a>
                <a class="btn btn-sm my-2 my-sm-0 mr-2 loginbtn" href="sign_up.php">Join Now</a>
                <div class="dropdown mr-2">
                    <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="userMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <a class="mdi mdi-account  btn btn-sm my-2 my-sm-0"> Đăng nhập</a>
                    </button>
                    <div class="dropdown-menu" aria-labelledby="userMenu">
                        <a class="dropdown-item" href="login.php">Đăng nhập</a>
                        <a class="dropdown-item" href="sign_up.php">Đăng ký</a>
                    </div>
                </div>
            </div> -->
            <div class="form-inline mr-2">
                <a class="btn btn-sm my-2 my-sm-0 mr-2" href="admin/dangnhap.php">
                    <i class="mdi mdi-star-outline" id="review" aria-hidden="true"></i> Quản trị viên
                </a>

                <?php if ($logged_in_user): ?>
                    <div class="dropdown mr-2">
                        <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="userMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <a class="mdi mdi-account  btn btn-sm my-2 my-sm-0"> <?= htmlspecialchars($logged_in_user->firstname . ' ' . $logged_in_user->lastname) ?></a>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="userMenu">
                            <a class="dropdown-item" href="hosocanhan.php">Tài khoản</a>
                            <a class="dropdown-item" href="dangxuat.php">Đăng xuất</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="dropdown mr-2">
                        <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="userMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <a class="mdi mdi-account  btn btn-sm my-2 my-sm-0"> Đăng nhập</a>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="userMenu">
                            <a class="dropdown-item" href="dangnhap.php">Đăng nhập</a>
                            <a class="dropdown-item" href="dangky.php">Đăng ký</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>