<?php 
	require 'config.php'; 
	$pdo = new PDO($dsn, $user, $pass); 
	$pdo->setAttribute( 
		PDO::ATTR_ERRMODE, 
		PDO::ERRMODE_EXCEPTION 
);