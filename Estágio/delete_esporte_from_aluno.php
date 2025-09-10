<?php
	include 'functions.php';
	if(isset($_GET['idE'])) {
		$idE = $_GET['idE'];
        $idA = $_GET['idA'];
		$prosesA = new FunctionAluno();
		$prosesA->deletar_esporte_from_aluno($idA, $idE);
		header("Location: visualizar_aluno.php?idA=" . $idA);
	}
?>