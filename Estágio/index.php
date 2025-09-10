<?php
include 'functions.php';

// Credenciais fixas
const USUARIO_VALIDO = 'admin';
const SENHA_VALIDA = '12345';

// Processar login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $senha = $_POST['senha'] ?? '';
    
    if ($usuario === USUARIO_VALIDO && $senha === SENHA_VALIDA) {
        session_start();
        $_SESSION['logado'] = true;
        header('Location: index2.php');
        exit;
    } else {
        $erro = 'Credenciais inválidas';
    }
}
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
              </ul>
          </nav>
        </div>
    </header>


    <div class="content-container-login"> 
      <div class="login-container">
        <h1 class="uppercase login-title">Acesso Restrito</h1>
        
        <?php if (isset($erro)): ?>
            <p class="error-message"><?= htmlspecialchars($erro) ?></p>
        <?php endif; ?>
        
        <form method="POST" class="login-form">
            <div class="login-form-group">
                <label for="usuario">Usuário:</label>
                <input type="text" id="usuario" name="usuario" required>
            </div>
            
            <div class="login-form-group">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>
            </div>
            
            <div class="login-botao">
                <button type="submit" class="botao-entrar">Entrar</button>
            </div>
        </form>
    </div>
    </div>


    <footer class="block footer">
    </footer>
</body>
</html>