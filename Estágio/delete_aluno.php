<?php
	include 'functions.php';
	if(isset($_GET['idA'])) {
		$idA = $_GET['idA'];
		$prosesA = new FunctionAluno();
		$prosesA->delete_aluno($idA);
		header("Location: index2.php");
	}
?>