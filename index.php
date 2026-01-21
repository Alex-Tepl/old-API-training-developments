<?php

	//$method = $_POST;
	//var_dump($method);

	$host = 'localhost';
	$user = 'root';
	$pass = '';
	$name = 'testmydb';
	
	$link = mysqli_connect($host, $user, $pass, $name);

	
	$method = $_SERVER['HTTP_X_TEST'];
	
	$name = $_REQUEST['name'];
	$age = $_REQUEST['age'];
	$salary = $_REQUEST['salary'];
	
	
		switch ($method)  
		{
			case 'GET':

				$query = "SELECT * FROM users WHERE name='$name' AND age='$age'";
				
				$result = mysqli_query($link, $query);
				
				$motion = mysqli_fetch_assoc($result);
				
				$arr = json_encode($motion);
				
				echo $arr;
				
			break;
			
			
			case 'POST':
			
				$query = "INSERT INTO users SET name='$name', age='$age', salary='$salary'";
				
				$result = mysqli_query($link, $query);
				
				$res = 'пользователь добавлен!';
				
				echo $res;
				
			break;
			
			
			case 'PUT':
			
				$query = "UPDATE users SET salary='$salary' WHERE name='$name' AND age='$age'";
				
				$result = mysqli_query($link, $query);
				
				$res = 'пользователь отредактирован!';
				
				echo $res;
				
			break;
			
			
			case 'DELETE':
			
				$query = "DELETE FROM users WHERE name='$name' AND age='$age'";
				
				$result = mysqli_query($link, $query);
				
				$res = 'пользователь удалён!';
				
				echo $res;
				
			break;
		
		}



/*
	$uri = $_SERVER['REQUEST_URI'];

	preg_match('#^/([0-9]+)/([0-9]+)/?$#', $uri, $match);
	
	if (isset($match[1]) and isset($match[2])) {
		echo mt_rand($match[1], $match[2]);
	} else {
		echo 'error';
	}
*/



/*
	$token = 'secret';

	if(isset($_GET['token']) and $_GET['token'] === $token)
	{
		if(isset($_GET['num']))
		{
			echo $_GET['num'] ** 2;
			
		} else {
			
			echo 'error';
		}
		
	} else {
		
		echo 'incorrect token';
	}



	$host = 'localhost'; // имя хоста
	$user = 'root';      // имя пользователя
	$pass = '';          // пароль
	$name = 'testmydb';      // имя базы данных
	
	$link = mysqli_connect($host, $user, $pass, $name);
	
	

	$id     = $_GET['id'];
	$query  = "SELECT * FROM users WHERE id=$id";
	$result = mysqli_query($link, $query);
	
	$user   = mysqli_fetch_assoc($result);
	
	header('Content-Type: application/json');
	echo json_encode($user, true);



	//echo json_encode(range($_POST['num1'], $_POST['num2']));
	
	//echo 'num is : ' . $_GET['num1'] . ' - ' . $_GET['num2'];
	
	if (!isset($_GET['num'])) {
		
		echo json_encode('Hello123123, world!');
		
	} else {
		
		echo 'error';
	}
	
*/
	

?>