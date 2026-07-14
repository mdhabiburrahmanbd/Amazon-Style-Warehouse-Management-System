<?php include '../config/database.php';
if($_POST){
$a=$_POST['aisle'];$r=$_POST['rack'];$s=$_POST['shelf'];$b=$_POST['bin'];$c=$_POST['capacity'];
mysqli_query($conn,"INSERT INTO locations(aisle,rack,shelf,bin,capacity) VALUES('$a','$r','$s','$b',$c)");
echo "Saved";
}
?><form method='post'>
Aisle<input name='aisle'><br>Rack<input name='rack'><br>Shelf<input name='shelf'><br>Bin<input name='bin'><br>Capacity<input name='capacity'><br><button>Save</button></form>