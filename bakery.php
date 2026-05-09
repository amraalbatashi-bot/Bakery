<html>
<body>
<h1>Customer  Registration</h1>
<form action="" method="post">
Phone  :<input type ="number" name ="phone ">
<br><br>
City :<input type ="text" name ="city">
<br><br>
Email: <input type="email" name="username">
<br><br>

Passwrod : <input type="password" name="pass1">
<br><br>
Re enter passwrod : <input type="password" name="pass2">
<br><br>
<input type="submit" name="sb" value="register">
</form>
</body>
</html>



<?php
if (isset ($_POST['sb'])){
 
include "dbcon.php";  //conection between files 
//validation
if (!empty( $_POST ['username'] && 
	(!empty( $_POST ['pass1'] && 
    (!empty ($_POST ['pass2']
	(!empty( $_POST ['cname'] && 
	(!empty( $_POST ['age'] && 
    (!empty ($_POST ['address']&&
	(!empty( $_POST ['phone'] && 
	(!empty( $_POST ['city'])))))))))))))))){
		
		
		$sql ="INSERT INTO customertbl(cname,age,address,phone,city)
		           VALUES (:a, :b,:c , :d , :e)";
				   
				   
				   $stmt = $conn-> prepare($sql);
				   $stmt -> execute(array(
				   ':a'=> $_POST['cname'],
					':b'=> $_POST['cage'],
					':c'=>$_POST ['address'],
					':d'=> $_POST['phone'],
					':e'=>$_POST ['city'] ));
				   echo"data saved ";
//------------------------------------------------------------------------------		
		
		//select query
		$sql = "select max (cid) as abc from customertbl";
		//execute the query
		$stmt=$conn->query($sql);
		//$row is an associative array
		$row=$stmt->fetch(PDO::FETCH_ASSOC);
		//check for data
		$n=$stmt->rowcount();
		
		if($n==1){
			$id="{$row['abc']}";
		   
		}else echo "no Row Selected";
		
		
		
		
//----------------------------------------------------------------------------		
		
		//Insert query
	if ($_POST['pass']==$_POST['pass2']){
	$sql="INSERT INTO usertbl (email,password,cid) VALUES (:a, :b, :c)";
	$stmt = $conn-> prepare($sql);
	$stmt -> execute (array(
	                ':a'=> $_POST['username'],
					':b'=>$_POST ['pass1'],
					':c'=> $id));
					
					header("Location:login.php");
					
					
					echo "Data saved";
	}echo "password is not same";
}echo "password empty";
}





//dsplay query
$stmt=$conn->query($sql);
$row=$stmt->fetchAll(PDO::FETCH_ASSOC);
$n=$stmt->rowCount();
if($n>0){
	echo"<table border = '1'>";
	echo"<tr>";
	echo "<th>Customer ID </th> ";
	echo "<th>Customer Name </th> ";
	echo "<th>Customer Age </th> ";
	echo "<th>Customer Address </th> ";
	echo "<th>Customer Phone  </th> ";
	echo "<th>Customer City </th> ";
	echo"</tr>";
	foreach($row as $r){
		echo"<tr>";
		echo "<td>{$r['cid']} </td>";
		echo "<td>{$r['cname']} </td>";
		echo "<td>{$r['age']} </td>";
		echo "<td>{$r['address']} </td>";
		echo "<td>{$r['phone']} </td>";
		echo "<td>{$r['city']} </td>";
	echo"</tr>";
	}
	echo"</table>";
	
}else echo "no row was selected ";

?>