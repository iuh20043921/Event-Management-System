<?php include 'include/init.php'; ?>
<?php
     if (!isset($_SESSION['id'])) {
         redirect_to("../");
     }
    $event_wedding =   EventWedding::find_all();
?>
<?php $users_profile = Users::find_by_id($_SESSION['id']); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Thông Tin Sự Kiện</title>

    <!-- Bootstrap core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/dashboard.css" rel="stylesheet">
    <link href="css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <!--  <link href="css/bootstrap.css" rel="stylesheet">-->
    <link rel="stylesheet" type="text/css"
          href="https://cdn.materialdesignicons.com/2.1.19/css/materialdesignicons.min.css">
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,500,700" rel="stylesheet">
    <style>
        table.table.table-striped.table-bordered.table-sm {
            font-size:12px;
        }
        .tooltip {
            font-size: 12px;
        }

        td.special {
            padding: 0;
            padding-top: 8px;
            padding-left:6px;
            padding-bottom:6px;
            padding-right:6px;
            margin-top:5px;
            text-transform: capitalize;
        }
      
        div.dataTables_wrapper div.dataTables_paginate {
            font-size: 11px;
        }

    </style>
</head>

<body>

<?php include_once 'include/sidebar.php'; ?>


<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h4 class="h4 mt-4 ml-3">Mục Thông Tin Sự Kiện</h4>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group mr-2">
            <a class="btn btn-md btn-success" style="font-size: 12px;" href="themthongtinsukien.php"><i class="mdi mdi-account-plus mr-2"></i> Thêm sự kiện mới.</a>
        </div>
    </div>
</div>

<?php
    if ($session->message()) {
        echo $session->message();
    }
?>

<table id="example" class="table table-striped table-hover table-bordered table-sm" cellspacing="0" width="100%" style="background: white;padding: 0 5px;">

    <thead>
        <tr>
            <th>Tiêu Đề</th>
            <th>Mô Tả</th>
            <th>Vị Trí</th>
            <th>Trạng Thái</th>
            <th>Ngày Tổ Chức</th>
            <th>Thời Gian</th>
            <th>Giá Vé</th>
            <th>Tools</th>
        </tr>
    </thead>
  
    <tbody>
       <?php foreach ($event_wedding as $events) : ?>
        <tr>
            
            <td class="special"><?= trim_body($events->title, 30); ?></td>
          
            <td class="special"><?= trim_body($events->description, 20);  ?></td>
            
            <td class="special"><?= trim_body($events->location, 20); ?></td>
            
            <td class="special"><?= ($events->status == 0) ? 'Chưa xong' : 'Chính thức'; ?></td>
            
            <td class="special"> <?= empty($events->wedding_date) ? 'Unpublished' : $events->wedding_date; ?></td>
            
            <td class="special"><?= $events->time_start; ?></td>             
            <td class="special"><?= number_format($events->ticket_price); ?> VND</td>
            
            <td>
                <a href="suathongtinsukien.php?id=<?= $events->id; ?>" class="btn btn-info btn-sm active"><i class="mdi mdi-account-edit"></i></a>
                <a href="xoathongtinsukien.php?id=<?= $events->id; ?>" class="btn btn-danger btn-sm active"><i class="mdi mdi-delete"></i></a>
                <a href="../chitietdatve.php?id=<?= $events->id; ?>" target="_blank" class="btn btn-warning btn-sm active"><i class="mdi mdi-eye"></i></a>
            </td>

        </tr>

    <?php endforeach; ?>
    </tbody>
</table>
</main>
</div>
</div>

<!-- Bootstrap core JavaScript
================================================== -->
<!-- Placed at the end of the document so the pages load faster -->
<script src="js/jquery-3.2.1.slim.min.js"></script>
<script>window.jQuery || document.write('<script src="../../../../assets/js/vendor/jquery-slim.min.js"><\/script>')</script>
<script src="js/popper.min.js"></script>
<script src="../js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.dataTables.min.js"></script>
<script src="js/dataTables.bootstrap4.min.js"></script>
<script>
  
    $(document).ready(function() {
        $('#example').DataTable({language: {
            "decimal":        "",
            "emptyTable":     "Không có dữ liệu",
            "info":           "Hiển thị _START_ đến _END_ trong _TOTAL_ mục",
            "infoEmpty":      "Hiển thị 0 đến 0 trong 0 mục",
            "infoFiltered":   "(lọc từ _MAX_ mục)",
            "infoPostFix":    "",
            "thousands":      ",",
            "lengthMenu":     "Hiển thị _MENU_ mục",
            "loadingRecords": "Đang tải...",
            "processing":     "Đang xử lý...",
            "search":         "Tìm kiếm:",
            "zeroRecords":    "Không tìm thấy kết quả phù hợp",
            "paginate": {
                "first":      "Đầu",
                "last":       "Cuối",
                "next":       "Sau",
                "previous":   "Trước"
            },
            "aria": {
                "sortAscending":  ": sắp xếp tăng dần",
                "sortDescending": ": sắp xếp giảm dần"
            }
        }});
        $('[data-toggle="tooltip"]').tooltip();
    });

    
    
</script>

</body>
</html>