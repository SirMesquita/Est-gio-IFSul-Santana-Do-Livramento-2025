<?php
	include 'functions.php';
	if(isset($_GET['idE'])) {
		$idE = $_GET['idE'];
		$prosesE = new FunctionEsporte();
		$prosesE->delete_esporte($idE);
		header('http://localhost/1%20-%20Aréa%20de%20Trabalho/7%20-%20Estágio/index2.php');
		header("Location: index2.php");
	}
?>