<?php
include_once 'admin/include/init.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: dangnhap.php");
    exit();
}
$logged_in_user = Account_Details::find_by_user_id($_SESSION['user_id']);
$account = Accounts::find_by_user_id($logged_in_user->user_id);
$_SESSION['user_email'] = $account->user_email;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $logged_in_user->firstname = $_POST['firstname'];
    $logged_in_user->lastname = $_POST['lastname'];
    $logged_in_user->phone = $_POST['phone'];
    $logged_in_user->city = $_POST['city'];

    if ($logged_in_user->save()) {
        $success_message = "Cập nhật thông tin thành công!";
    } else {
        $error_message = "Cập nhật thất bại. Vui lòng thử lại.";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tài khoản của tôi</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans|Roboto" rel="stylesheet">
    <link rel="stylesheet" type="text/css"
          href="https://cdn.materialdesignicons.com/2.1.19/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <link href='calendar/all.css' rel='stylesheet'>

    <link href='calendar/fullcalendar.min.css' rel='stylesheet' />

    <link href='calendar/fullcalendar.print.min.css' rel='stylesheet' media='print' />

    <script src='calendar/moment.min.js'></script>

    <script src='admin/calendar/jquery.min.js'></script>
    <script src="js/bootstrap.min.js"></script>

    <script src='admin/calendar/fullcalendar.min.js'></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@3.10.2/dist/locale/vi.js"></script>

    <link rel="stylesheet" type="text/css"
          href="https://cdn.materialdesignicons.com/2.1.19/css/materialdesignicons.min.css">
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,500,700" rel="stylesheet">


    <style>
        .sidebar {
            height: 100vh;
            border-right: 1px solid #ddd;
            /* background-color: #dc3545; đỏ tươi */
            padding: 10px;
            font-size: 18px; /* chữ to */
            width: 200px; /* thu nhỏ */
        }
        .sidebar .list-group-item.active {
            background-color: #dc3545; /* đỏ */
            color: white;
            font-weight: bold;
            border-color: #dc3545;
        }
        .nav-link.active {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .content-section {
            display: none;
        }
        .content-section.active {
            display: block;
        }
    </style>
</head>
<body>
<?php include 'include/nav.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-2 sidebar py-4">
            <div class="list-group">
                <a href="#" class="list-group-item list-group-item-action active" onclick="showSection(event, 'profile')">Thông tin cá nhân</a>
                <a href="#" class="list-group-item list-group-item-action" onclick="showSection(event, 'events')">Sự kiện đã đăng ký</a>
                <a href="#" class="list-group-item list-group-item-action" onclick="showSection(event, 'password')">Sự kiện đã đặt vé</a>
            </div>
        </nav>

        <!-- Main content -->
        <main class="col-md-9 p-4">
            <div id="profile" class="content-section active">
                <h4>Thông tin cá nhân</h4>
                <?php if (!empty($success_message)) : ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($success_message) ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Đóng">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>
                <form method="post">
                    <div class="form-group">
                        <label for="firstname">Họ</label>
                        <input type="text" class="form-control" name="firstname" id="firstname" value="<?= htmlspecialchars($logged_in_user->firstname) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="lastname">Tên</label>
                        <input type="text" class="form-control" name="lastname" id="lastname" value="<?= htmlspecialchars($logged_in_user->lastname) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" value="<?= htmlspecialchars($account->user_email) ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="phone">Số điện thoại</label>
                        <input type="text" class="form-control" name="phone" id="phone" value="<?= htmlspecialchars($logged_in_user->phone) ?>">
                    </div>
                    <div class="form-group">
                        <label for="city">Thành phố</label>
                        <input type="text" class="form-control" name="city" id="city" value="<?= htmlspecialchars($logged_in_user->city) ?>">
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-danger">Cập nhật thông tin</button>
                </form>
            </div>

            <div id="events" class="content-section">
                <h4>Sự kiện đã đăng ký</h4>
                <div id='calendar'></div>
            </div>

            <div id="password" class="content-section">
                <h4>Sự kiện đã đặt vé</h4>
                <p>Danh sách các vé bạn đã đặt sẽ hiển thị ở đây...</p>
            </div>

        </main>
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
<script>
    let calendarInitialized = false;

    function initCalendar() {
        if (!calendarInitialized) {
            $('#calendar').fullCalendar({
                locale: 'vi',
                header: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'month,agendaWeek,agendaDay'
                },
                events: 'calendar/api/Sukiendadangky.php',
                editable: false,
                eventLimit: true
            });
            calendarInitialized = true;
        }
    }

    function showSection(event, id) {
        event.preventDefault();
        $('.content-section').removeClass('active');
        $('#' + id).addClass('active');

        $('.list-group-item').removeClass('active');
        $(event.target).addClass('active');

        if (id === 'events') {
            initCalendar();
        }
    }

    $(document).ready(function() {
        // Nếu trang load mà tab events active thì khởi tạo luôn calendar
        if ($('#events').hasClass('active')) {
            initCalendar();
        }
    });
</script>
</body>
</html>
