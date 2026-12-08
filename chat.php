<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>

<div class="chat">
  <div class="chat__modal">
    <div class="modal__close"></div>
    <p class="modal__title">Assistente UJ</p>

    <p class="modal__text">Fale conosco. Para começar com o<br /> seu atendimento, insira seus dados:</p>

    <form class="modal__form">
      <div class="modal__input">
        <input type="text" name="nome" placeholder="Nome" />
      </div>

      <div class="modal__input">
        <input type="text" name="email" placeholder="E-mail" />
      </div>

      <div class="modal__input">
        <select>
          <option>É nosso aluno?</option>
        </select>
      </div>

      <div class="modal__input">
        <input type="text" name="tel" placeholder="Telefone" />
      </div>
    </form>

    <div class="modal__buttons">
      <a href="#" class="modal__back">Voltar</a>
      <a href="#" class="modal__button">Enviar</a>
    </div>
  </div>

  <a href="#" class="chat__button"></a>

  <div class="buttons">
    <?php
      $pageData = get_post();
      $pageTitle = $pageData->post_title;
    ?>
    <?php if($pageTitle !== 'Home Alunos') : ?>
    <a href="#inscricao" rel="modal:open">Faça aqui sua inscrição</a>
    <a href="#informacoes" rel="modal:open">Solicitar informação</a>
    <?php endif;?>
    <?php if($pageTitle === 'Home Alunos') : ?>
    <a class="<?php echo $pageTitle === 'Home Alunos' ? 'btn--full' : '';?>"
      href="https://www.unijorge.edu.br/reingresso/index.html">Reingresso</a>
    <?php endif;?>
  </div>
</div>
