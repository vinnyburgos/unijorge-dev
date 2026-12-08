<?php get_header(); ?>
<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php // Template Name: Ouvidoria ?>

<main class="page page--atendimento">
  
  <section class="payment-offers">
  
<head>
  <title>Ouvidoria UJ</title>
  <link rel="stylesheet" href="style.css" />
</head>
<div class=body>

  <div class="container">
    <a href="https://wwwdev.unijorge.edu.br/" class="voltar">&lt; Voltar</a>
    <h1><span class="titulo-ouvidoria">OUVIDORIA</span></h1><br>

    <p>
      A Ouvidoria Unijorge acolhe, em última instância, reclamações, denúncias, sugestões ou elogios dos/as alunos/as, professores/as e corpo técnico-administrativo sobre os serviços prestados pela Instituição, com o objetivo de ampliar os canais de comunicação com a comunidade universitária, prestando atendimento individualizado e auxiliando na identificação de serviços, ferramentas ou procedimentos que podem ser melhorados, assessorando, assim, a Reitoria.
    </p>

    <p>
      A Ouvidoria, atua em acordo com o Plano de Desenvolvimento Institucional da Unijorge, que tem como valor a inteligibilidade nas atitudes, primar por uma comunicação objetiva, significativa, agregadora e democrática.
    </p>

    <p>
       A Ouvidoria tem como objetivo, também, promover a participação nos processos de decisão a serem tomados pela gestão, indicar necessidades de diagnóstico de situações críticas, bem como, mediar situações de conflito.
    </p>

    <p>
      Com esse intuito, a Ouvidoria da Unijorge foi criada, estreitando os vínculos com seus públicos e garantindo os seus direitos.
    </p>
    <br><br>
    <p>Para realizar uma manifestação na Ouvidoria, basta acessar o link abaixo:</p>
    <a href="https://unijorge.omd.com.br/unijorge/externo/cadastro.do" class="btn-ouvidoria">SOLICITAÇÕES OUVIDORIA</a>
  </div>

<style>
  .body {
  font-family: futura-pt, sans-serif;;
  margin: 0;
  padding: 0;
}

.container {
  max-width: 900px;
  margin: 40px auto;
  padding: 20px;
}

.voltar {
  color: #333;
  text-decoration: none;
  font-size: 14px;
  display: inline-block;
  margin-bottom: 20px;
}

.titulo-ouvidoria {
  font-size: 60px;
  color: #014c84;
  font-weight: bold;
  margin-bottom: 20px;
}

p {
  margin-bottom: 20px;
font-size: 16px;
color: #383838;
font-family: futura-pt, sans-serif;
}

.btn-ouvidoria {
  display: inline-block;
  background-color: #004b7f;
  color: #fff;
  padding: 12px 20px;
  text-decoration: none;
  border-radius: 4px;
  font-weight: bold;
  font-size: 14px;
  margin-top: 10px;
}

</style>
</div>
  <?php include 'modais.php'; ?>
</div>
<?php get_footer(); ?>