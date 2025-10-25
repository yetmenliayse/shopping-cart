<?php include 'connect.php';

// update query
if(isset($_POST['update_product_quantity'])){
    $update_value=$_POST['update_quantity'];
   // echo $update_value;
   $update_id=$_POST['update_quantity_id'];
   //echo $update_id;

   //query
   $update_quantity_query=mysqli_query($conn,"update `cart` set 
   quantity=$update_value where id=$update_id");
   if($update_quantity_query){
    header('location:cart.php');
   }
}
   if(isset($_GET['remove'])){
    $remove_id=$_GET['remove'];
    //echo $remove_id;
    mysqli_query($conn,"Delete from `cart` where id=$remove_id");
    header('location:cart.php');
   }
   if(isset($_GET['delete_all'])){
    mysqli_query($conn,"Delete from `cart`");
    header('location:cart.php');
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart Page -Project</title>
     <!-- css file-->
 <link rel="stylesheet" href="css/style.css">
<!--font awesome link -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" 
integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous"
 referrerpolicy="no-referrer" />
</head>

<body>
<!--include header-->
<?php include 'header.php';?>
<div class="container">
    <section class="shopping_cart">
        <h1 class="heading">SEPETİM</h1>
        <table>

        <?php 
        $select_cart_product=mysqli_query($conn,"Select * from `cart`");
        $num=1;
        $grand_total=0;
        if(mysqli_num_rows($select_cart_product)>0){
            echo"
            <thead>
                <th>Seri Numarası</th>
                <th>Ürün Adı</th>
                <th>Ürün Resmi</th>
                <th>Ürün Fiyatı</th>
                <th>Ürün Miktarı</th>
                <th>Toplam Fiyat</th>
                <th>Action</th>
            </thead>
            <tbody>";

            while($fetch_cart_products=mysqli_fetch_assoc($select_cart_product)){
                ?>
                 <tr>
                    <td><?php  echo $num?></td>
                    <td><?php echo $fetch_cart_products['name']?></td>
                    <td>
                        <img src="images/<?php echo $fetch_cart_products['image']?>" alt="Laptop">
                    </td>
                    <td><?php echo $fetch_cart_products['price']?> ₺</td>
                    <td>
                        <form action="" method="post">
                            <input type="hidden" value="<?php echo $fetch_cart_products['id']?>" name="update_quantity_id">
                        <div class="quantity_box">
                            <input type="number" min="1" value="<?php echo $fetch_cart_products['quantity']?>" name="update_quantity">
                            <input type="submit" class="update_quantity" value="Güncelle" name="update_product_quantity">
                        </div>
                        </form>
                    </td>
                    <td><?php echo $subtotal=number_format($fetch_cart_products['price'] * $fetch_cart_products['quantity'])?> ₺</td>
                    <td>
                        <a href="cart.php?remove=<?php echo $fetch_cart_products ['id']?>"
                        onclick="return confirm('Bu öğeyi silmek istediğinizden emin misiniz?')">
                            <i class="fas fa-trash"></i>Kaldır
                        </a>
                    </td>
                </tr>
                <?php
                $grand_total+=($fetch_cart_products['price'] * $fetch_cart_products['quantity']);
                $num++;
            }
        }else{
           echo "<div class='empty_text'>Sepet Boş</div>";
        }
        ?>
            
            </tbody>
        </table>

        <!--php code-->
          <!--bottom area-->
        <?php
        if($grand_total>0){
        echo "<div class='table_bottom'>
            <a href='shop_products.php' class='bottom_btn'>Alışverişe Devam Et</a>
            <h3 class='bottom_btn'>Toplam Tutar : <span> $grand_total ₺</span></h3>
            <a href='checkout.php' class='bottom_btn'>Ödeme işlemine geçin</a>
        </div>";
       
        
        ?>
      
        
        <a href="cart.php?delete_all" class="delete_all_btn">
            <i class="fas fa-trash"></i>Tümünü sil</a>
        </a>
        <?php
    }else{
        echo "";
    }
    ?>
    </section>
</div>
    
</body>
</html>