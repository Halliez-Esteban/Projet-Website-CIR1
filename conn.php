<?php	
	
	$servername ='localhost'; 
	$username ='root'; 
	$password ='root'; 
	$database ='ajout';
	
	$conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
	$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
	
	
?>