<?php
  include 'functions.php';
  require 'autenticar.php';
  verificaLogin();
  $prosesA = new FunctionAluno();
  $prosesE = new FunctionEsporte();
  $idA = 1;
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
                  <li class="nav--item"><a class="uppercase letter-spacing-3 content-btn" content-id="listar-esportes" href="#">Esportes</a>
                  <li class="nav--item"><a class="uppercase letter-spacing-3 content-btn" content-id="listar-alunos" href="#">Alunos</a>
                  <li class="nav--item"><a class="uppercase letter-spacing-3 content-btn" content-id="inserir-esporte" href="#">Inserir-Esporte</a>
                  <li class="nav--item"><a class="uppercase letter-spacing-3 content-btn" content-id="inserir-aluno" href="#">Inserir-Aluno</a>
              </ul>
          </nav>
        </div>
    </header>


    <div class="content-container"> 
      <div class="content listar-esportes" id="listar-esportes">
        <h1>LISTA DE ESPORTES</h1>
        <div class="table--container">
            <table class="table--esportes text-black">
                  <thead>
                  <tr style="border-bottom: 2px solid hsl(var(--clr-dark)/ 0.8);">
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
                <tr>
                  <th scope="row" ><?=$data->idEsporte ?></th>
                  <td><?=$data->nomeEsporte ?></td>
                <td class="table--botoes">
                  <a href="visualizar_esporte.php?idE=<?=$data->idEsporte ?>" type="button" class="botao-vincular text-white">Visualizar</a>
                  <a href="update_esporte.php?idE=<?=$data->idEsporte ?>" type="button" class="botao-editar text-white">Editar</a>
                  <a href="delete_esporte.php?idE=<?=$data->idEsporte ?>" type="button" class="botao-deletar text-white">Deletar</a>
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
      <div class="show content listar-alunos" id="listar-alunos">
          <h1>LISTA DE ALUNOS</h1>
          <div class="table--container">
            <table class="table--alunos text-black">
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
                  $result = $prosesA->read_data_aluno();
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
                <td class="table--botoes">
                  <a href="visualizar_aluno.php?idA=<?=$data->idAluno ?>" type="button" class="botao-vincular text-white">Visualizar</a>
                  <a href="edit_aluno.php?idA=<?=$data->idAluno ?>" type="button" class="botao-editar text-white">Editar</a>
                  <a href="delete_aluno.php?idA=<?=$data->idAluno ?>" type="button" class="botao-deletar text-white">Deletar</a> 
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
      <div class="content inserir-esporte text-dark ff-sans-cond" id="inserir-esporte">
        <h1 style="grid-row: 1; grid-column: 2;" class="fs-700">Inserir Esporte</h1> 
        <form class="form--inserir-esporte" action="insert_esporte.php" method="post">          
            <div style="grid-row: 1;">
              <label for="nome-esporte" class="ff-gotham-light text-dark fs-500">Nome: </label>
              <input type="text" class="" id="nome-esporte" name="nome-esporte" placeholder="Insira o nome do esporte.."> <br>
            </div>
            <div style="display: flex; flex-direction: column; align-items: center;">
              <button type="submit" name="Save" style="grid-row: 2;" class="ff-gotham-light text-dark fs-400">Cadastrar</button>  
            </div>
        </form>
      </div>
      <div class="content inserir-aluno" id="inserir-aluno">
        <h1 class="text-dark" style="grid-row: 1; grid-column: 2; place-content: center;">INSERIR ALUNO</h1>
        <form class="form--inserir-aluno" style="grid-row: 2; grid-column: 2;" action="insert_aluno.php" method="post" enctype="multipart/form-data">
          <div style="grid-column: 1;">
            <label for="nome-aluno" class="text-dark">Nome:</label> <br>
            <input type="text" id="" name="nome" placeholder="Digite o nome do aluno...">
          </div>
          <div style="grid-column: 2;">
            <label for="matricula-aluno" class="text-dark">Matrícula:</label> <br>
            <input type="text" id="" name="matricula" placeholder="Digite a matrícula do Aluno...">
          </div>
          <div style="grid-row: 2; grid-column: 1;">
            <label for="data-aluno" class="text-dark">Data de Nascimento:</label> <br>
            <input type="date" id="" name="dataNasc" >
          </div>
          <div style="grid-row: 2; grid-column: 2;">
            <label for="genero-aluno" class="text-dark">Gênero: </label>
            <select id="cidades" name="cidade">
              <option value="">-- Selecione --</option>
              <option value="Masculino">Masculino</option>
              <option value="Feminino">Feminino</option>
            </select>
          </div>
          <div style="grid-row: 3; grid-column: 1 / span 2; display: flex; flex-direction: column; align-items: center;">
            <label for="numero-doc-aluno" class="text-dark">Número do Documento: </label>
            <input type="text" id="" style="width: 80%;" name="numeroDoc" placeholder="Digite o número do documento...">
          </div>
          <div style="grid-row: 4; display: flex; flex-direction: column; align-items: center;">
            <label for="identidadefrente" class="text-dark identidade">Identidade (frente)</label>
            <input type="file" name="identidadefrente" id="identidadefrente" class="text-dark">
          </div>
          <div style="grid-row: 4; grid-column: 2; display: flex; flex-direction: column; align-items: center;">
            <label for="identidadeVerso" class="text-dark identidade">Identidade (verso)</label>
            <input type="file" name="identidadeVerso" id="identidadeVerso" class="text-dark" >
          </div>
          <div style="grid-row: 5; grid-column: 1 / span 2; display: flex; flex-direction: column; align-items: center; margin-bottom: 7vh;">
            <button name="Save" type="submit" class="cadastrar">Cadastrar</button>
          </div>
        </form>
      </div>
    </div>


    <footer class="block footer">
    </footer>
</body>
</html>