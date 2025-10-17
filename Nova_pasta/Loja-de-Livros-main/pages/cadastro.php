<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Página & Prosa</title>
    <link rel="stylesheet" href="../css/cadastro.css" />
    <link rel="shortcut icon" href="../src/images/favicon-32x32.png" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap"
        rel="stylesheet">
</head>

<body>
    <?php
    $mensagem = "";
    //informaçoes sobre o banco
        $dbname="PROJETINHO";
        $host="127.0.0.1";
        $nome="root";
        $senha="222";
        //banco conetado
        try {
            $pdo= new PDO("mysql:dbname=$dbname;host=$host","$nome","$senha");
            
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            
        }catch (PDOException$e) {
            echo "erro banco";
        }

        //verifica dados de post
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nome= $_POST['nome'];
            $email= $_POST['email'];
            $telefone= $_POST['telefone'];
            $senha= $_POST['senha'];
            $senha2= $_POST['Csenha'];

            //verifica se tem algo dentro das variaveis
            if (empty($nome) || empty($email) || empty($senha) || empty($telefone)) {
                $mensagem= "<p class='nome' Preencha todos os campos";
                
            }elseif(strlen($email) < 3) {
                $mensagem= "<p style='color:red;'>EMAIL INVÁLIDO.</p>";
            } elseif (strlen($nome) < 3) {
                $mensagem= "<p style='color:red;'>Nome deve ter no mínimo 3 letras.</p>";
            }elseif (!preg_match('/^\d{10,}$/', $telefone)) {
                $mensagem= "<p style='color:red;'>Telefone inválido. Digite apenas números e no mínimo 10 dígitos.</p>";
            }elseif (strlen($senha) < 6) {
                $mensagem= "<p style='color:red;'>Senha deve ter no mínimo 6 caracteres.</p>";
            } else {
                //ve se o email é valido
                try {
                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        throw new Exception("EMAIL INVÁLIDO!", 1);
                    }
                    //ve se as senhas colidem
                    if ($senha !== $senha2) {
                        echo "<p style='color:red;'>As senhas não coincidem!</p>";
                    } else {
                        // Verificar se email já existe
                        $cmd = $pdo->prepare("SELECT COUNT(*) FROM loginn WHERE email = :email");
                        $cmd->bindValue(":email", $email);
                        $cmd->execute();
                        $emailExists = $cmd->fetchColumn();

                        if ($emailExists) {
                            $mensagem= "<p style='color:red;'>Este email já está cadastrado. Por favor, escolha outro ou faça login.</p>";
                        } else {
                            // Aqui seria interessante usar hash na senha (mais seguro)
                            

                            // Inserir no banco
                            $cmd = $pdo->prepare("INSERT INTO loginn (nome, email, telefone, senha) VALUES (:nome, :email, :telefone, :senha)");
                            $cmd->bindValue(":nome", $nome);
                            $cmd->bindValue(":email", $email);
                            $cmd->bindValue(":telefone", $telefone);
                            $cmd->bindValue(":senha", $senha);
                            $cmd->execute();

                            $mensagem= "<p id='SemMuldial' style='color:green;'>Registrado com sucesso!</p>";
                            $mensagem .= "<a href='pag3.php'><button id='i1' type='button'>ENTRAR</button></a>";
                        }
                    }
                } catch (Exception $e) {
                    printf("<br>MENSSAGEM: %s", $e->getMessage());
                    echo "<br>CODIGO: ". $e->getCode();
                }
            }
        }

    ?>

    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="../index.html">

                <img class="logo" src="../src/images/pagina e prosa.png" alt="logo" />
                <!-- <span>Página & Prosa</span> -->
            </a>

            <nav class="main-nav" id="mainNav">
                <a href="#passos">Passos</a>
                <a href="#comissoes">Comissões</a>
                <a href="#beneficios">Benefícios</a>
                <a href="#como-funciona">Como funciona</a>
                <a class="btn-cta" href="cadastro.html">Comece a vender</a>



            </nav>


            <button id="menuToggle" class="menu-toggle" aria-label="Abrir menu">
                ☰
            </button>
        </div>
    </header>

    <main class="cadastro-main">
    <section class="cadastro-section container">
      <h1>Crie sua conta</h1>
      <p>Preencha os campos abaixo para começar a vender seus livros.</p>

      <form id="cadastroForm" class="cadastro-form" method="POST">
        <div class="form-group">
          <label for="nome">Nome completo</label>
          <input type="text" id="nome" name="nome" placeholder="Seu nome" required>
        </div>

        <div class="form-group">
          <label for="email">E-mail</label>
          <input type="email" id="email" name="email" placeholder="exemplo@email.com" required value="<?php echo htmlspecialchars($email ?? '');?>">
        </div>

        <div class="form-group">
          <label for="telefone">Telefone</label>
          <input type="tel" id="telefone" name="telefone" placeholder="(11) 99999-9999" required value="<?php echo htmlspecialchars($telefone ?? '');?>">
        </div>

        <div class="form-group">
          <label for="senha">Senha</label>
          <input type="password" id="senha" name="senha" placeholder="********" required>
        </div>

        <div class="form-group">
          <label for="confirmarSenha">Confirmar senha</label>
          <input type="password" id="confirmarSenha" name="Csenha" placeholder="********" required>
        </div>

        <button type="submit" class="btn-cta">Cadastrar</button>
        
        <p class="mensagem" id="mensagem"><?php echo $mensagem; ?></p>
      </form>
    </section>
  </main>
        
    <footer class="site-footer">
        <div class="container footer-grid">
            <!-- <div>
                <h4>Página & Prosa</h4>
            </div> -->

            <!-- <div>
                <h4>Links úteis</h4>
                <ul>
                    <li><a href="#passos">Passos</a></li>
                    <li><a href="#comissoes">Comissões</a></li>
                    <li><a href="#como-funciona">Como funciona</a></li>
                </ul>
            </div> -->

            <div>
                <h4>Contato</h4>
                <p>vendedor@exemplo.com</p>
            </div>
        </div>

        <div class="footer-bottom">
            <small>© 2025 Página & Prosa — Todos os Direitos Reservados.
            </small>
        </div>
    </footer>

  


</body>

</html>