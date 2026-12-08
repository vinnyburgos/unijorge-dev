<?php
  $groupRules = get_field("normas_e_procedimentos");
  $titleRules = $groupRules ['titulo'];
  $subtitleRulesLoans = $groupRules['subtitulo_emprestimo'];
  $descriptionRulesLoans = $groupRules['descricao_emprestimo'];
  $descriptionRulesLoansAttention = $groupRules['descricao_emprestimo_atencao'];

  $listItem = $groupRules ['lista_subtitulo_descricao'];
?>

<section class="rules-procedures">
  <h1 class="rules-procedures__title">
    <?php echo $titleRules; ?>
  </h1>

  <div class="rules-procedures__loans" data-hide-text>
    <h2 class="rules-procedures__subtitle">
      <?php echo $subtitleRulesLoans; ?>
    </h2>

    <div class="rules-procedures__body-loans" >
      <?php echo $descriptionRulesLoans; ?>
    </div>

    <!-- TABELA -->
    <?php
      $groupTable = $groupRules["tabelas"];
      $listContainerTable = $groupTable['listagem_tabelas'];
    ?>
    <?php foreach($listContainerTable as $itemContainer) : ?>
      <?php
        $listTable = $itemContainer['lista_conteudo_linha'];
      ?>
      <div class="template__table template__table--library">
        <table style="width: 549px">
          <?php foreach($listTable as $table) : ?>
            <?php
              $typeContent = $table['tipo_de_conteudo'];
            ?>
            <?php if($typeContent === "titulo") : ?>
              <?php
                $listLinhaTable = $table['lista_linha_tabela'];
              ?>
              <tr>
                <?php foreach($listLinhaTable as $tableContent) : ?>
                  <?php
                    $titleContent = $tableContent['titulo'];
                  ?>
                  <th>
                    <?php echo $titleContent; ?>
                  </th>
                <?php endforeach; ?>
              </tr>
            <?php endif; ?>

            <?php if($typeContent === "corpo") : ?>
              <?php
                $listLinhaTableBody = $table['lista_linha_tabela_corpo'];
              ?>
              <tr>
                <?php foreach($listLinhaTableBody as $tableContentBody) : ?>
                  <?php
                    $text = $tableContentBody['texto_corpo'];
                  ?>
                  <td>
                    <?php echo $text; ?>
                  </td>
                <?php endforeach; ?>
              </tr>
            <?php endif; ?>

          <?php endforeach; ?>
        </table>
      </div>
    <?php endforeach; ?>

    <?php echo $descriptionRulesLoansAttention; ?>

    <span class="read-more mobile-only" data-show-text>Leia mais +</span>
  </div>

  <?php foreach($listItem as $itemRules) : ?>
    <?php
      $subtitleRules = $itemRules['subtitulo'];
      $descriptionRules = $itemRules['descricao'];
    ?>
    <h2 class="rules-procedures__subtitle">
      <?php echo $subtitleRules; ?>
    </h2>

    <div class="rules-procedures__body" data-hide-text>
      <?php echo $descriptionRules; ?>

      <span class="read-more mobile-only" data-show-text>Leia mais +</span>
    </div>
  <?php endforeach; ?>

</section>

