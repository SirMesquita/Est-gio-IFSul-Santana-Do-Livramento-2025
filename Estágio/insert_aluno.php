<?php
	include 'functions.php';
	if(isset($_POST['Save'])) {
		$nome = $_POST['nome'];
        $matricula = $_POST['matricula'];
        $dataNasc = $_POST['dataNasc'];
        $genero = $_POST['genero'];
        $numeroDoc = $_POST['numeroDoc'];

        $identidadeFrente = $_FILES['identidadefrente']['name'];
		$tmp_name2 = $_FILES['identidadefrente']['tmp_name'];
		$diretorio2 ="media/docs/".$identidadeFrente;
		move_uploaded_file($tmp_name2, $diretorio2);

        $identidadeVerso = $_FILES['identidadeVerso']['name'];
		$tmp_name = $_FILES['identidadeVerso']['tmp_name'];
		$diretorio ="media/docs/".$identidadeVerso;
		move_uploaded_file($tmp_name, $diretorio);

		$prosesA = new FunctionAluno();
		$prosesA->insert_data_aluno($nome, $matricula, $dataNasc, $genero, $numeroDoc, $identidadeFrente, $identidadeVerso);
		header("Location: index2.php");
	}
?>