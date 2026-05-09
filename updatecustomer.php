<?php
if (isset($_GET['cid'])){
	$cid =$_GET['cid'];
	
	
include "dbcon.php";
$sql="select * from customertbl where cid=$cid ";
$stmt=$conn->query($sql);
$r=$stmt->fetch(PDO::FETCH_ASSOC);
$n=$stmt->rowCount();


if($n==1){ 
	 "testing ";
	    $cname={$r['cname']};
        $age={$r['age']};
	 	$address={$r['address']};
		$phone={$r['phone']};
		$city={$r['city']};
		
	
}else echo "no row was selected ";


}





?>
<html>
<body>
<h1>Customer  Registration</h1>
<form action="" method="post">
Name :<input type ="text" name ="cname" value="<?php if(!empty($cname))[echo $cname;}?>">
<br><br>
Age:<input type ="number" name ="age" value="<?php if(!empty($age))[echo $age;}?>">
<br><br>
Address :<input type ="text" name ="address" value="<?php if(!empty($address))[echo $address;}?>">
<br><br>
Phone  :<input type ="number" name ="phone " value="<?php if(!empty($phone))[echo $phone;}?>">
<br><br>
City :<input type ="text" name ="city" value="<?php if(!empty($city))[echo $city;}?>">
<br><br>
<input type="submit" name="sb" value=" =Update">


Passwrod : <input type="password" name="pass1">
<br><br>
Re enter passwrod : <input type="password" name="pass2">
<br><br>
<input type="submit" name="sb" value="register">
</form>
</body>
</html>