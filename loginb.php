<html>
<body>
<h1>Login form </h1>
<form action="" method="post" >
Email:<input type="email" name="username">
<br><br>
Password:<input type="password" name="username">
<br><br>

  <label>
    <input type="radio" name="color" value="blue"> Blue
  </label>


<input type="submit" name="sb" value="Login">
</form>
</body>

</html>

<?php
session_start();
if (isset ($_POST['sb'])){
 
include "dbcon.php";  

if (!empty( $_POST ['username'] && 
	!empty( $_POST ['pass']))){
		$un=$_POST['username'];
		$pass=$_POST['pass'];
		 
		$sql="select email,password,usertype from usertbl where 
		email = '$un'";
		
		$stmt=$conn->query($sql);
		
		$row=$stmt->fetch(PDO::FETCH_ASSOC);
		
		$row=$stmt->fetchAll(PDO::FETCH_ASSOC); for more than 1 row
		
		
		
		$n=$stmt->rowcount();
		
		if($n==1){
			
		 if ($pass==$row['password']){
			 
			 if ($row['usertype']=='c' or $row['usertype']=='C'){
				 $_SESSION['cid']=$row['cid'];
				 header ("Location: product.php");
			 }else {
				 header("Location:adminprofile.php");
			 }
			 
		  }else echo"password is wrong ";
			
		}else echo"username not found ";
		
	}else echo "fill in the data in all fields  ";
}
?>