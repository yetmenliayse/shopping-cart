<!--delete logic-->

<!--php code-->
<?php
include 'connect.php';
if(isset($_GET['delete'])){
    $delete_id=$_GET['delete'];
    $delete_query=mysqli_query($conn,"Delete from `products` where id=$delete_id") or
    die("Sorgu başarısız oldu");
    if($delete_query){
        echo "Ürün silindi";
       header('location:view_products.php');
    }else{
        echo "Ürün silinmedi";
        header('location:view_products.php');
    }
}
?>