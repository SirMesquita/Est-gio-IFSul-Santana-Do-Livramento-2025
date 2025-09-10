<?php
  include 'functions.php';
  require 'autenticar.php';
  verificaLogin();
  $idE = $_GET['idE'];
  $prosesA = new FunctionAluno();
  $prosesE = new FunctionEsporte();
  $nomeEsporte = $prosesE->select_esporte($idE);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="icon" type="image/png" sizes="32x32" href="./assets/favicon-32x32.png">
  <!-- Google fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;700&family=Bellefair&family=Barlow:wght@400;700&display=swap"
      rel="stylesheet">
      
  <!-- Meu CSS -->
  <link rel="stylesheet" href="css/style.css">

  <!-- Meus Scripts -->
  <script src="scripts/content.js" defer></script>

  <title>Estágio</title>
</head>
<body class="home">
    <header class="block header">
        <div class="flex header--content">
          <div>
            <img src="assets/shared/logo_branco.png" alt="space tourism logo" class="logo">
          </div>
            
          <!-- navbar -->
          <button class="mobile-nav-toggle" aria-controls="primary-navigation">
          <span class="sr-only" aria-expanded="false">Menu</span></button>
      
          <nav class="nav" style="--gap: 2.4rem; padding-right: 1rem;">
              <ul id="primary-navigation" data-visible="false" class="primary-navigation underline-indicators flex">
                  <li class="nav--item"><a class="uppercase letter-spacing-3" href="index2.php">Voltar</a>
              </ul>
          </nav>
        </div>
    </header>


    <div class="content-container"> 
      <div class="show content RE--listar-alunos" id="listar-alunos">
          <h1 class="uppercase"><?= $nomeEsporte ? htmlspecialchars($nomeEsporte) : 'Aluno não encontrado'; ?>  </h1>
          <div class="table--container">
            <table class="RE--table--alunos text-black">
                  <thead>
                    <tr>
                      <th scope="col">ID</th>
                      <th scope="col">Nome</th>
                      <th scope="col">Matricula</th>
                      <th scope="col">Data de Nascimento</th>
                      <th scope="col">Genero</th>
                      <th scope="col">Número do Documento</th>
                      <th scope="col">Documento <br> (Frente)</th>
                      <th scope="col">Documento <br> (Verso)</th>
                    </tr>
                  </thead>
                <tbody>
                <?php
                    $result = $prosesA->read_alunos_por_esporte($idE);
                    if(!empty($result)){
                      foreach($result as $data):
                ?>
                <tr>
                  <th scope="row"><?=$data->idAluno ?></th>
                  <td><?=$data->nomeAluno ?></td>
                  <td><?=$data->matricula ?></td>
                  <td><?=$data->dataNasc ?></td>
                  <td><?=$data->genero ?></td>
                  <td><?=$data->numeroDoc ?></td>
                  <td><img src="media/docs/<?=$data->identidadefrente ?>"></td>
                  <td><img src="media/docs/<?=$data->identidadeVerso ?>"></td>
                <td class="table--botoes" >
                  <a href="visualizar_aluno.php?idA=<?=$data->idAluno ?>" type="button" class="botao-vincular text-white">Visualizar</a>
                  <a href="delete_aluno_from_esporte.php?idA=<?= $data->idAluno ?>&idE=<?= $idE ?>" type="button" class="botao-deletar">Deletar</a>
                </td>
              </tr>
              <?php endforeach;
                } else {
              ?>
              <tr>
                <td colspan="8">Nenhum aluno vinculado a este esporte</td>
              </tr>
              <?php
                }
              ?> 
              </tbody>  
            </table>
          </div> 
      </div> 
    </div>


    <footer class="block footer">
    </footer>
</body>
</html>