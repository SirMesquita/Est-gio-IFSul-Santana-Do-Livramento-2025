<?php
	include 'functions.php';
	if(isset($_POST['Save'])) {
		$nome = $_POST['nome-esporte'];

		$prosesE = new FunctionEsporte();
		$prosesE->insert_data_esporte($nome);
		header("Location: index2.php");
	}
?>