<?php include 'admin/include/init.php'; ?>

<?php 
    $blogEvent = EventWedding::getEventBlogs();
 ?>
<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Sự Kiện</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans|Roboto" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.materialdesignicons.com/2.1.19/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/datepicker.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background: #fff;
            margin-top:6%;
        }

       /* img.card-img-top {
            width: 100%;
            height: 350px;
            -webkit-border-radius:0;
            -moz-border-radius:0;
            border-radius:0;
        }

        .card-body {
            background: #EDEDED;
            padding: 1rem;
        }

        .font-custom {
            font-size: 16px;
        }

        .color_gray {
            color: #555;
        }*/
       /* .color_light {
            color: #999;
            font-weight: 600;
        }
        h6.font-custom {
            color: #555;
        }
        a.btn-stamp:hover {
            text-decoration: none;
        }
        img.image-stock {
            width: 86px;margin-left: 6px;margin-bottom: 6px;
        }
        .card-style {
            background: none;border:0;
        }*/
    </style>
</head>
<body>
<?php
include "include/nav.php";
?>
<section style="padding: 40px 0; background-color: #f3f3f3;">
  <div style="max-width: 1350px; margin: 0 auto; padding: 0 20px;">
    <h2 style="text-align: center; font-size: 32px; font-weight: bold; margin-bottom: 40px;">Sự kiện của chúng tôi</h2>

    <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
      <?php foreach ($blogEvent as $blog_item): ?>
        <div style="background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); width: 100%; max-width: 310px; overflow: hidden; display: flex; flex-direction: column;">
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
  </div>
</section>
<footer class="pt-3">
    <div class="row">
        <div class="col-12 col-md">
            <div class="text-center">
                <small class="d-block mb-3 text-muted">&copy; <?php echo date('Y')?> - 20043921_Nguyễn Ngọc Bình & 20039261_Trần Hoàng Gia Khánh - Công nghệ mới trong phát triển ứng dụng CNTT</small>
            </div>
        </div>
    </div>
</footer>
<!-- <div class="container">
    <div class="row">
        <div class="col-lg-12">
            <h4 class="h2 text-center mb-0">Cảm hứng sự kiện mới nhất</h4>
            <p class="text-muted text-center">Khám phá ý tưởng, mẹo và bài viết truyền cảm hứng cho sự kiện của bạn.</p>
        </div>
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
            <a href="real-weddings.php" class="btn btn-lg btn-block btn-explore">EXPLORE MORE INSPIRATION</a>
        </div>

       
    </div>
</div> -->

<!-- Optional JavaScript -->
<!-- jQuery first, then Popper.js, then Bootstrap JS -->
<script src="js/jquery-3.2.1.slim.min.js"></script>
<script src="js/jquery.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>