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
                  <li class="nav--item">
                    <a class="uppercase letter-spacing-3" href="#" onclick="window.history.back(); return false;">Voltar</a>
                  </li>
              </ul>
          </nav>
        </div>
    </header>


    <div class="content-container"> 
        <div class="EA--editar-aluno-form">
        <h1 class="uppercase">Editar Aluno: <?= htmlspecialchars($aluno->nomeAluno) ?></h1>
        
        <form action="editar_proses.php" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="idA" value="<?= $aluno->idAluno ?>">
          
          <div class="EA--form-grid">
            <!-- Coluna 1 - Informações Pessoais -->
            <div class="EA--form-column">
              <div class="EA--form-group">
                <label for="nomeAluno">Nome Completo:</label>
                <input type="text" id="nomeAluno" name="nomeAluno" value="<?= htmlspecialchars($aluno->nomeAluno) ?>" required>
              </div>
              
              <div class="EA--form-group">
                <label for="matricula">Matrícula:</label>
                <input type="text" id="matricula" name="matricula" value="<?= htmlspecialchars($aluno->matricula) ?>" required>
              </div>
              
              <div class="EA--form-group">
                <label for="dataNasc">Data de Nascimento:</label>
                <input type="date" id="dataNasc" name="dataNasc" value="<?= htmlspecialchars($aluno->dataNasc) ?>" required>
              </div>
              
              <div class="EA--form-group">
                <label for="genero">Gênero:</label>
                <select id="genero" name="genero" required>
                  <option value="Masculino" <?= $aluno->genero == 'Masculino' ? 'selected' : '' ?>>Masculino</option>
                  <option value="Feminino" <?= $aluno->genero == 'Feminino' ? 'selected' : '' ?>>Feminino</option>
                  <option value="Outro" <?= $aluno->genero == 'Outro' ? 'selected' : '' ?>>Outro</option>
                </select>
              </div>
            </div>
            
            <!-- Coluna 2 - Documentos -->
            <div class="EA--form-column">
              <div class="EA--form-group">
                <label for="numeroDoc">Número do Documento:</label>
                <input type="text" id="numeroDoc" name="numeroDoc" value="<?= htmlspecialchars($aluno->numeroDoc) ?>" required>
              </div>
              
              <div class="EA--form-group">
                <label>Documento Frente Atual:</label>
                <img src="media/docs/<?= htmlspecialchars($aluno->identidadefrente) ?>" class="doc-preview">
                <label for="identidadefrente" class="EA--file-upload-label">
                  Alterar Documento Frente
                  <input type="file" id="identidadefrente" name="identidadefrente" accept="image/*">
                </label>
              </div>
              
              <div class="EA--form-group">
                <label>Documento Verso Atual:</label>
                <img src="media/docs/<?= htmlspecialchars($aluno->identidadeVerso) ?>" class="doc-preview">
                <label for="identidadeVerso" class="EA--file-upload-label">
                  Alterar Documento Verso
                  <input type="file" id="identidadeVerso" name="identidadeVerso" accept="image/*">
                </label>
              </div>
            </div>
          </div>
          
          <div class="EA--form-buttons">
            <button type="submit" class="EA--botao-salvar">Salvar Alterações</button>
            <a href="visualizar_aluno.php?idA=<?= $aluno->idAluno ?>" class="EA--botao-cancelar">Cancelar</a>
          </div>
        </form>
      </div>
    </div>


    <footer class="block footer">
    </footer>
</body>
</html>