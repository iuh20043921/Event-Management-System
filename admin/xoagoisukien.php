<?php include("include/init.php"); ?>

<?php 

if(empty($_GET['id'])) {
	redirect_to("dichvu.php");
}

$category = Category::find_by_id($_GET['id']);

if($category) {
	$session->message("<div class=\"alert alert-danger alert-dismissible fade show\" role=\"alert\">
              <strong><i class='mdi mdi-account-alert'></i></strong> Gói sự kiện {$category->wedding_type}  đã xóa thành công.
              <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-label=\"Đóng\">
                <span aria-hidden=\"true\">&times;</span>
              </button>
            </div>");
	$category->delete_photo();
	redirect_to("dichvu.php");
} else {
	redirect_to("dichvu.php");
}

?>
