<?php
  $groupAboutWhy = get_field('aba_-_porque_a_uj');
  $groupContent = $groupAboutWhy['conteudo_da_aba'];
  $titleContent = $groupContent['titulo'];
  $titleMission = $groupContent['titulo_missao'];
  $textMission = $groupContent['texto_missao'];
  $titleVision = $groupContent['titulo_visao'];
  $textVision = $groupContent['texto_visao'];
  $titleValues = $groupContent['titulo_valores'];
  $textValues = $groupContent['texto_valores'];
  $textContent = $groupContent['texto'];
?>
<div class="values template-wisiwig">
  <h2 class="values__title"><?php echo $titleContent;?></h2>

  <div class="values__item values__item--mission">
    <p class="item__title"><?php echo $titleMission;?></p>
    <p class="item__text"><?php echo $textMission;?></p>
  </div>

  <div class="values__item values__item--vision">
    <p class="item__title"><?php echo $titleVision;?></p>
    <p class="item__text"><?php echo $textVision;?></p>
  </div>

  <div class="values__item">
    <p class="item__title"><?php echo $titleValues;?></p>
    <p class="item__text"><?php echo $textValues;?></p>

    <div class="values__item values__item--lista values__item--values" data-hide-text>
      <?php echo $textContent;?>


     <span class="item__more mobile-only" data-show-text>Leia mais +</span>
    </div>

  </div>

  <!-- <div class="values__item">
    <p class="item__title">Objetivos e Metas</p>
    <p class="item__text"><b>São objetivos do Centro Universitário Jorge Amado:</b></p>

    <div class="item__read-more" data-hide-text>
      <ul class="item__list">
        <li class="item__text">
          Promover o desenvolvimento do conhecimento científico em articulação com os diversos saberes construídos na
          realidade empírica, estimulando a interpretação e a compreensão reflexiva no processo de aprendizagem
          discente.
        </li>
        <li class="item__text">
          Formar profissionais em diferentes áreas de conhecimento para a participação no desenvolvimento da sociedade
          brasileira e colaborar na sua formação contínua.
        </li>
        <li class="item__text">
          Formar profissionais com habilidades de leitura, de avaliação e de intervenção no contexto social,
          considerando a amplitude, a diversidade e a complexidade das demandas contemporâneas.
        </li>
        <li class="item__text">
          Incentivar o trabalho de iniciação científica, visando ao desenvolvimento da ciência e da tecnologia com base
          nos princípios da ética, da democracia, da responsabilidade social e da coexistência das diferenças.
        </li>
        <li class="item__text">
          Reconhecer e valorizar a diversidade cultural circulante na instituição e na realidade macrossocial, como
          legado de memória e de identidade política que reflete a aprendizagem significativa entre os sujeitos em uma
          dinâmica coletiva e interativa.
        </li>
        <li class="item__text">
          Promover a divulgação de conhecimentos culturais, científicos e técnicos para comunicar o saber por meio do
          ensino, de publicações e de formas de socialização do conhecimento estabelecidas pelos princípios da equidade
          e dos direitos humanos.
        </li>
        <li class="item__text">
          Promover o conhecimento acadêmico na direção do aperfeiçoamento profissional e sociopolítico contínuo, com
          base em práticas pedagógicas problematizadoras que estimulem a autonomia e a pró-atividade, considerando a
          história das gerações como referência para a aprendizagem.
        </li>
        <li class="item__text">
          Prestar serviços especializados à comunidade e estabelecer com esta uma relação de reciprocidade e de
          conhecimento horizontal, em um trabalho institucional de extensão acadêmica referido nos princípios da
          responsabilidade social.
        </li>
        <li class="item__text">
          Efetivar intercâmbios e interações acadêmicas com instituições que promovam a educação, a ciência, a cultura e
          a arte, a fim de assegurar a universalidade da missão institucional de formar profissionais socialmente
          responsáveis atualizados tecnologicamente.
        </li>
      </ul>

      <div class="values__item values__item--lista">
        <p class="item__text"><b>Considerando a missão institucionalmente estabelecida e buscando assegurar o
            cumprimento de nossos objetivos, foram estabelecidas as seguintes metas prioritárias:</b></p>
        <ul class="item__list">
          <li class="item__text">
            Manutenção da reconhecida qualidade de ensino;
          </li>
          <li class="item__text">
            Permanente reestruturação dos cursos, visando à atuação integrada, à interdisciplinaridade e à
            indissociabilidade do ensino, iniciação científica e extensão; • Implantação e consolidação de programas de
            pós-graduação;
          </li>
          <li class="item__text">
            Adequação permanente da Biblioteca às necessidades do ensino e da extensão;
          </li>
          <li class="item__text">
            Adequação contínua dos Laboratórios às necessidades do ensino e extensão; • Ampliação e atualização de
            equipamentos necessários ao bom funcionamento dos órgãos de Coordenação, nas áreas de graduação,
            pós-graduação e extensão;
          </li>
          <li class="item__text">
            Consolidação do Centro de Carreiras; • Expansão do Programa de Iniciação Científica;
          </li>
          <li class="item__text">
            Incremento dos programas de prestação de serviços à comunidade e de extensão, mediante a divulgação dos
            resultados do ensino e das pesquisas desenvolvidas, e da promoção de cursos de capacitação nos diferentes
            segmentos profissionais;
          </li>
          <li class="item__text">
            Incentivo à participação do Pessoal Discente, Docente e Técnico- Administrativo, no desenvolvimento do
            Centro Universitário;
          </li>
          <li class="item__text">
            Consolidação do Programa de Avaliação Institucional.
          </li>
        </ul>
      </div>

      <span class="item__more mobile-only" data-show-text>Leia mais +</span>
    </div>

  </div> -->
<div style="margin-top: 110px;">
<div style="display: block;width:  100%;text-align: center;"><?php echo $texto_legal = get_field('texto_legal', 3020); ?></div>
</div>
</div>
