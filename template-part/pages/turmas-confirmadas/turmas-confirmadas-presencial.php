<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php
  $titleSection = get_field('titulo_da_secao');
?>
<section class="campi campi--turmas-confirmadas">
  <div class="campi__header">
    <h1 class="campi__title"><?php echo $titleSection;?></h1>
  </div>

  <div class="campi__filters">
    <div class="campi__filter">
      <input name="city" id="campi-search" type="text" placeholder="Você pode buscar pelo nome da turma que deseja" />
      <div class="filter__button filter__button--search active"></div>
      <div class="filter__button filter__button--clear"></div>
    </div>
  </div>

  <!-- TABELA -->
  <?php
      $groupTableClasses = get_field("tabela_turmas_confirmadas_presencial");
      $groupTable = $groupTableClasses["tabelas"];
      $listContainerTable = $groupTable['listagem_tabelas'];
    ?>
    <?php foreach($listContainerTable as $itemContainer) : ?>
      <?php
        $listTable = $itemContainer['lista_conteudo_linha'];
      ?>
      <div class="template__table template__table--confirmed-classes">
        <table  style="width: 880px">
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
                $count = 0;
              ?>
              <tr>
                <?php foreach($listLinhaTableBody as $tableContentBody) : ?>
                  <?php
                    $text = $tableContentBody['texto_corpo'];
                  ?>
                  <td class="<?php echo $count < 1 ? 'texto-curso' : '' ?>">
                    <?php echo $text; ?>
                  </td>
                  <?php $count++; ?>
                <?php endforeach; ?>
              </tr>
            <?php endif; ?>

          <?php endforeach; ?>
          <tr class="not-found">
            <td colspan="4">Não encontramos o curso desejado</td>
          </tr>
        </table>
      </div>
    <?php endforeach; ?>
</section>
