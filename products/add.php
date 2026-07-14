<?php include '../config/database.php';
if($_POST){
$sku=$_POST['sku']; $name=$_POST['name']; $barcode=$_POST['barcode'];
mysqli_query($conn,"INSERT INTO products(sku,product_name,barcode) VALUES('$sku','$name','$barcode')");
echo "Saved";
}
?>
<form method='post'>
SKU:<input name='sku'><br>
Name:<input name='name'><br>
Barcode:<input name='barcode'><br>
<button>Save</button>
</form>