<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Minha primeira página</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>

<body>
  <div class="container">

    <!-- LINGUAGEM PHP -->
    <?php
    $curso = "Sistemas";
    $estudante = "Fernanda Thalia Licoski";

    ?>

    <!-- CABEÇALHO DA MINHA PÁGINA  -->
    <header>
      <!-- IMAGEM -->
      <img src="assets/bts.png" alt="bts">

      <!-- TÍTULO -->
      <h1>Esse é meu primeiro projeto WEB e eu amo BTS</h1>
      <!-- PARÁGRAFO DE DESCRIÇÃO -->
      <p>Me chamo <b><?php echo $estudante; ?></b> aluna do 3° período de <?php echo $curso ?></p>
    </header>

    <!-- MENU DE NAVEGAÇÃO -->
    <nav>
      <!-- LISTA DESORDENADA -->
      <ul>
        <li>
          <a href="tags.html">Tags HTML</a>
        </li>
        <li>
          <a href="css.html">CSS</a>
        </li>
      </ul>

    </nav>



  </div>

</body>

</html>