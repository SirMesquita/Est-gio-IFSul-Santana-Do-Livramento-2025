<?php
include 'functions.php';
require 'autenticar.php';
  verificaLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idA = $_POST['idA'];
    $nomeAluno = $_POST['nomeAluno'];
    $matricula = $_POST['matricula'];
    $dataNasc = $_POST['dataNasc'];
    $genero = $_POST['genero'];
    $numeroDoc = $_POST['numeroDoc'];
    
    // Processamento dos arquivos
    $identidadefrente = $_FILES['identidadefrente']['name'] ?: null;
    $identidadeVerso = $_FILES['identidadeVerso']['name'] ?: null;
    
    // Se novos arquivos foram enviados, faz o upload
    if ($_FILES['identidadefrente']['name']) {
        $target_dir = "media/docs/";
        $target_file = $target_dir . basename($_FILES['identidadefrente']['name']);
        move_uploaded_file($_FILES['identidadefrente']['tmp_name'], $target_file);
    } else {
        // Mantém o arquivo existente
        $aluno = (new FunctionAluno())->edit_aluno($idA);
        $identidadefrente = $aluno->identidadefrente;
    }
    
    if ($_FILES['identidadeVerso']['name']) {
        $target_dir = "media/docs/";
        $target_file = $target_dir . basename($_FILES['identidadeVerso']['name']);
        move_uploaded_file($_FILES['identidadeVerso']['tmp_name'], $target_file);
    } else {
        // Mantém o arquivo existente
        $aluno = (new FunctionAluno())->edit_aluno($idA);
        $identidadeVerso = $aluno->identidadeVerso;
    }
    
    // Atualiza no banco de dados
    $prosesA = new FunctionAluno();
    $prosesA->edit_data_aluno($idA, $nomeAluno, $matricula, $dataNasc, $genero, $numeroDoc, $identidadefrente, $identidadeVerso);
    
    // Redireciona de volta para a visualização do aluno
    header("Location: visualizar_aluno.php?idA=" . $idA);
    exit;
} else {
    header("Location: index2.php");
    exit;
}