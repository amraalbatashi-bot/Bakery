<?php
session_start();
$cid= $_SESSION ['cid'];
echo "<br> products page";
include "dbcon.php";


echo "<h1> Profile </h1>";
$sql="select * from customertbl where cid=$cid ";
$stmt=$conn->query($sql);
$row=$stmt->fetchAll(PDO::FETCH_ASSOC);
$n=$stmt->rowCount();


if($n>0){
	echo"<table border = '1'>";
	  echo"<tr>";
	     echo "<th>Customer ID </th> ";
	     echo "<th>Customer Name </th> ";b
	     echo "<th>Customer Age </th> ";
	     echo "<th>Customer Address </th> ";
	     echo "<th>Customer Phone  </th> ";
	     echo "<th>Customer City </th> ";
		echo "<th>Action<th> ";
	echo"</tr>";
	foreach($row as $r){
		echo"<tr>";
		echo "<td>{$r['cid']} </td>";
		echo "<td>{$r['cname']} </td>";
		echo "<td>{$r['age']} </td>";
		echo "<td>{$r['address']} </td>";
		echo "<td>{$r['phone']} </td>";
		echo "<td>{$r['city']} </td>";
		echo "<td>href='updatecustomer.php?cid={$r['cid']}'>update</td> ";
	echo"</tr>";
	}
	echo"</table>";
	
}else echo "no row was selected ";
?>