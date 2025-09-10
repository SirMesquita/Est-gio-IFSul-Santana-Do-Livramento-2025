
<?php
	include 'functions.php';
	if(isset($_POST['Save'])) {
    $idA = $_POST['idAluno'];
    $idE = $_POST['idEsporte'];
    $prosesV = new FunctionAluno();
    $prosesV->vincular_aluno($idA, $idE);
    header("Location: visualizar_aluno.php?idA=" . $idA);
}
?>

