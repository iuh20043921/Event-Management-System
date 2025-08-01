<?php include 'include/init.php'; ?>
<?php


    if (!isset($_SESSION['id'])) { redirect_to("../"); }
    $category = new Category();

    if (isset($_POST['submit'])) {

        $wedding_type = clean($_POST['wedding_type']);
        $price = clean($_POST['price']);
        
         if (empty($wedding_type) || empty($price)) {
            redirect_to("themgoisukien.php");
            $session->message("
            <div class=\"alert alert-danger alert-dismissible fade show\" role=\"alert\">
              <strong><i class='mdi mdi-account-alert'></i></strong> Vui lòng nhập đầy đủ thông tin.
              <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-label=\"Đóng\">
                <span aria-hidden=\"true\">&times;</span>
              </button>
            </div>");
            die();
        }
        $category->set_file($_FILES['preview_image']);
        $category->wedding_type = $wedding_type;
        $category->price = $price;
        $category->save_image();
        $category->save();
        redirect_to("dichvu.php");
        $session->message("
            <div class=\"alert alert-success alert-dismissible fade show\" role=\"alert\">
              <strong><i class='mdi mdi-check'></i></strong> {$category->wedding_type} đã thêm thành công.
              <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-label=\"Đóng\">
                <span aria-hidden=\"true\">&times;</span>
              </button>
            </div>");
    }


?>
<?php $users_profile = Users::find_by_id($_SESSION['id']); ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>Thêm Gói Sự Kiện</title>
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/dashboard.css" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="https://cdn.materialdesignicons.com/2.1.19/css/materialdesignicons.min.css">
        <link href="https://fonts.googleapis.com/css?family=Roboto:400,500,700" rel="stylesheet">
        <link rel="stylesheet" href="../css/bootstrap-datepicker.css">
        <style>
            body {
                margin-bottom: 2%;
            }
            .box-shadow {
                box-shadow: 0 0 2px 1px rgba(0, 0, 0, 0.3);
                font-size: 12px;
            }
            .form-control {
                font-size: 12px;
            }
            .datepicker {
                font-size: 12px;
            }
        </style>
    </head>

<body>

<?php include_once 'include/sidebar.php'; ?>

    <div class="container">

        <div class="row">

            <div class="col-lg-8 offset-2 pl-3 pb-3 box-shadow mt-4">
            
                <form method="post" action="" enctype="multipart/form-data">

                    <h4 class="h4 mt-4 pb-2" style="border-bottom: 1px solid #dee2e6!important;">Thêm Gói Sự Kiện Mới</h4>

                    <?php
                        if ($session->message()) {
                            echo ' <div class="form-group col-md-12">' . $session->message() . '</div>';
                        }
                    ?>

                    <div class="form-group">
                        <label for="wedding_type">Tên Gói Sự Kiện</label>
                        <input type="text" name="wedding_type" class="form-control" id="wedding_type"  placeholder="Nhập tên gói sự kiện">
                    </div>
                   
                    <div class="form-group">
                        <label for="price">Giá</label>
                        <input type="text" name="price" class="form-control" id="price"  placeholder="Nhập giá">
                    </div>

                    <div class="form-group">
                        <label for="preview_image">Hình ảnh</label>
                        <input type="file" name="preview_image">
                   </div>

                    <a href="dichvu.php" class="btn btn-sm btn-danger float-right" style="font-size: 12px;">Hủy</a>

                    <button type="submit" name="submit" class="btn btn-sm btn-success float-right mr-2" style="font-size: 12px;">Thêm</button>
                </form><!-- end of input form -->
            </div>
        </div>
    </div>



<?php include_once 'include/footer.php';?>
