<?php
  include 'functions.php';
  require 'autenticar.php';
  verificaLogin();
  $idA = $_GET['idA'];
  $prosesA = new FunctionAluno();
  $prosesE = new FunctionEsporte();
  $nomeAluno = $prosesA->select_aluno($idA);
  $idE = 1;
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
      <div class="show content listar-esportes" id="listar-esportes">
        <h1 class="uppercase"><?= $nomeAluno ? htmlspecialchars($nomeAluno) : 'Aluno não encontrado'; ?>  </h1>
        <div class="table--container">
            <table class="table--esportes text-black">
                  <thead>
                  <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nome</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                  $result = $prosesE->read_data_esporte();
                  if(!empty($result)){
                    foreach($result as $data):
                ?>
                <tr style="border-bottom: 2px solid black;">
                  <th scope="row"><?=$idE++ ?></th>
                  <td><?=$data->nomeEsporte ?></td>
                <td class="table--botoes">
                <form method="POST" action="vincular_proses.php" style="display: inline;">
                    <input type="hidden" name="idAluno" value="<?= $idA ?>">
                    <input type="hidden" name="idEsporte" value="<?= $data->idEsporte ?>">
                    <button type="submit" name="Save" class="botao-vincular">Vincular</button>
                </form>
                
                </td>
              </tr>
              <?php endforeach;
                } else {
              ?>
              <tr>
                <td>No Data</td>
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