<?php
  include 'functions.php';
  require 'autenticar.php';
  verificaLogin();
  $idA = $_GET['idA'];
  $prosesA = new FunctionAluno();
  $prosesE = new FunctionEsporte();
  $nomeAluno = $prosesA->select_aluno($idA);
  $aluno = $prosesA->get_aluno_completo($idA); // Busca todos os dados
  $nomeAluno = $aluno ? $aluno->nomeAluno : 'Aluno não encontrado';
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
                  <li class="nav--item"><a class="uppercase letter-spacing-3 content-btn" content-id="perfil" href="#">Perfil</a>
                  <li class="nav--item"><a class="uppercase letter-spacing-3 content-btn" content-id="esportes" href="#">Esportes</a>
                  <li class="nav--item"><a class="uppercase letter-spacing-3" href="index2.php">Voltar</a>
              </ul>
          </nav>
        </div>
    </header>


    <div class="content-container"> 
      <div class="show content RA--perfil-aluno text-black" id="perfil"> 
        <div class="RA--foto">
            <div class="foto-perfil">
                <img src="media/docs/<?= $aluno ? htmlspecialchars($aluno->identidadefrente) : 'placeholder.jpg' ?>" 
                    alt="Foto do documento" class="foto-documento">
            </div>
        </div>
        
        <div class="RA--info-pessoal">
            <h2 class="uppercase">Informações Pessoais</h2>
            <div class="info-item">
                <span class="info-label">Nome:</span>
                <span class="info-value"><?= $aluno ? htmlspecialchars($aluno->nomeAluno) : 'N/A' ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Matrícula:</span>
                <span class="info-value"><?= $aluno ? htmlspecialchars($aluno->matricula) : 'N/A' ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Data de Nascimento:</span>
                <span class="info-value"><?= $aluno ? date('d/m/Y', strtotime($aluno->dataNasc)) : 'N/A' ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Gênero:</span>
                <span class="info-value"><?= $aluno ? htmlspecialchars($aluno->genero) : 'N/A' ?></span>
            </div>
        </div>
        
        <div class="RA--info-documento">
            <h2 class="uppercase">Documento</h2>
            <div class="info-item">
                <span class="info-label">Número:</span>
                <span class="info-value"><?= $aluno ? htmlspecialchars($aluno->numeroDoc) : 'N/A' ?></span>
            </div>
            <div class="doc-images">
                <div class="doc-image">
                    <span class="info-label">Frente:</span>
                    <img src="media/docs/<?= $aluno ? htmlspecialchars($aluno->identidadefrente) : 'placeholder.jpg' ?>" 
                        alt="Documento frente" class="doc-img">
                </div>
                <div class="doc-image">
                    <span class="info-label">Verso:</span>
                    <img src="media/docs/<?= $aluno ? htmlspecialchars($aluno->identidadeVerso) : 'placeholder.jpg' ?>" 
                        alt="Documento verso" class="doc-img">
                </div>
            </div>
        </div>
        
        <div class="RA--botoes">
            <a href="vincular_aluno.php?idA=<?=$idA ?>" type="button" class="RA--botao-vincular text-white">Vincular Aluno a Novo Esporte</a>
            <a href="edit_aluno.php?idA=<?=$idA ?>" type="button" class="RA--botao-editar text-white">Editar</a>
            <a href="delete_aluno.php?idA=<?=$idA ?>" type="button" class="RA--botao-deletar text-white">Deletar</a> 
        </div>
      </div>
      <div class="content listar-esportes" id="esportes">
          <h1 class="uppercase"><?= $nomeAluno ? htmlspecialchars($nomeAluno) : 'Aluno não encontrado'; ?>  </h1>
          <div class="table--container">
            <table class="table--esportes text-black">
                <thead>
                    <tr style="border-bottom: 2px solid hsl(var(--clr-dark)/ 0.8);">
                        <th scope="col" style="border-right: 2px solid hsl(var(--clr-dark)/ 0.8);">ID</th>
                        <th scope="col" style="max-width: 15vh; display: flex; justify-content: start; margin-left: 1vh;">Nome</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                  $result = $prosesE->read_esportes_por_aluno($idA);
                  if(!empty($result)){
                    foreach($result as $data):
                ?>
                <tr style="border-bottom: 2px solid hsl(var(--clr-dark) / 0.8);">
                    <th scope="row" style="border-right: 2px solid hsl(var(--clr-dark)/ 0.8);"><?=$data->idEsporte ?></th>
                    <td><?=$data->nomeEsporte ?></td>
                <td class="table--botoes">
                    <a href="visualizar_esporte.php?idE=<?=$data->idEsporte ?>" type="button" class="botao-vincular text-white">Visualizar</a>
                    <a href="delete_esporte_from_aluno.php?idE=<?= $data->idEsporte ?>&idA=<?= $idA ?>" type="button" class="botao-deletar text-white">Deletar</a>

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