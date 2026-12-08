<?php $pathToImages = get_template_directory_uri() . '/dist/images/'; ?>
<?php
  $groupBanner = get_field('banner');
  $bannerDesktopUrl = $groupBanner['banner_desktop']['url'];
  $bannerMobileUrl = $groupBanner['banner_mobile']['url'];
  $bannerMobileAltText = $groupBanner['banner_mobile']['alt'];
?>
<section class="template">
  <picture class="template__banner">
    <source media="(min-width:900px)" srcset="<?php echo $bannerDesktopUrl ;?>">
    <img src="<?php echo $bannerMobileUrl;?>" alt="<?php echo $bannerMobileAltText;?>">
  </picture>
  <?php
    $contentInternationalOffice = get_field('conteudo');
  ?>
  <div class="template__body template-wisiwig">
    <a href="#" onclick="history.go(-1); return false;" class="template__back">Voltar</a>
    <?php echo $contentInternationalOffice; ?>
  </div>
  <?php
    $groupBlockDepoiment = get_field('bloco_depoimento');
    $groupDepoiment = $groupBlockDepoiment['depoimento'];
    $textDepoiment = $groupDepoiment['texto'];
    $nameStudent = $groupDepoiment['nome_do_aluno'];
    $intitulationStudent = $groupDepoiment['intitulacao_do_aluno'];
  ?>
  <div class="template__testimony">
    <div class="testimony__body">
      <p class="testimony__text"><?php echo $textDepoiment;?></p>
      <p class="testimony__author">
        <?php echo $nameStudent; ?>
        <span><?php echo $intitulationStudent;?></span>
      </p>
    </div>
    <?php
      $groupBlockDepoiment = get_field('bloco_depoimento');
      $groupCallToAction = $groupBlockDepoiment['call_to_action'];
      $textCallToAction = $groupCallToAction['texto'];
      $linkButton = $groupCallToAction['link_do_botao'];
    ?>
    <div class="testimony__cta">
      <p class="testimony__paragraph">
        <?php echo $textCallToAction;?>
      </p>

      <?php if($linkButton) { ?>
        <a href="<?php echo $linkButton;?>" class="template__button">Conferir</a>
      <?php } ?>
    </div>
  </div>

  <div class="template__grid">
    <?php
      $programList = get_field('programas');
    ?>
    <?php foreach($programList as $programItem) : ?>
    <?php
      $programTitle = $programItem['titulo'];
      $programDescription = $programItem['descricao'];
      $programLinkButton = $programItem['link_do_botao'];
    ?>
    <div>
      <h3 class="template__subtitle"><?php echo $programTitle;?></h3>
      <p class="template__paragraph">
        <?php echo $programDescription;?>
      </p>

      <a href="<?php echo $programLinkButton;?>" target="_blank" class="template__button">Conferir</a>
    </div>
    <?php endforeach;?>
    <!--
    <div>
      <p class="template__subtitle">Intercâmbio Acadêmico</p>
      <p class="template__paragraph">
        O Programa de Intercâmbio Acadêmica oferece a todos os estudantes da UNIJORGE (alunos de graduação,
        licenciatura, curso tecnológico, pós-graduação, das modalidades presencial e EAD) a oportunidade de realizar
        estudos em programas acadêmicos de instituições parceiras no exterior, o reconhecimento das disciplinas
        cursadas em outro país poderá ser conferido quando do retorno dos estudantes à nossa Instituição, a depender
        do desempenho deste durante o período de intercâmbio e do cumprimento adequado das cláusulas do Regulamento do
        Programa de Intercâmbio Acadêmico.
      </p>

      <a href="https://www.unijorge.edu.br/diferenciais/escritorio-internacional/intercambio-academico/index.html"
        target="_blank" class="template__button">Conferir</a>
    </div>

    <div>
      <p class="template__subtitle">Intercâmbio de Férias</p>
      <p class="template__paragraph">
        O Programa de Intercâmbio de Férias da UJ consiste na oferta de minicursos internacionais realizados durante
        as férias, pelo período de um mês, com o intuito de proporcionar o aprendizado de um idioma, a experiência da
        vivência internacional, e a imersão em uma nova cultura.
      </p>

      <a href="https://www.unijorge.edu.br/diferenciais/escritorio-internacional/intercambio-de-ferias/index.html"
        target="_blank" class="template__button">Conferir</a>
    </div>

    <div>
      <p class="template__subtitle">Viagens Guiadas</p>
      <p class="template__paragraph">
        O Programa VIGA - Viagem Guiada consiste na realização de viagens curtas, com duração de até 15 dias, que são
        oferecidas durante o semestre letivo e guiadas por professores selecionados. Esse programa visa proporcionar
        ao aluno um conhecimento que vai além da sala de aula, ampliando o aprendizado a partir da vivência em uma
        realidade e cultura diferentes da nossa. Os alunos e professores que realizam a VIGA participam de palestras,
        cursos e visitas acadêmicas e empresarias, onde são abordados os conteúdos que estão atrelados ao projeto
        pedagógico dos cursos sob a óptica de outro país.
        Na Unijorge você também aprende fora da sala de aula!
      </p>

      <a href="https://www.unijorge.edu.br/diferenciais/escritorio-internacional/viagens-guiadas/index.html"
        target="_blank" class="template__button">Conferir</a>
    </div>

    <div>
      <p class="template__subtitle">Internacional Students</p>
      <p class="template__paragraph">
        Para realizar o Intercâmbio Acadêmico na Unijorge, é preciso que a sua universidade seja uma de nossas
        parceiras internacionais. Sua candidatura deverá ser emitida pela sua universidade, dentro dos prazos
        estabelecidos semestralmente, e divulgados ao representante do Departamento de Intercâmbio.
      </p>

      <a href="https://www.unijorge.edu.br/diferenciais/escritorio-internacional/internacional-students/index.html"
        target="_blank" class="template__button">Conferir</a>
    </div>

    <div>
      <p class="template__subtitle">Hospede um Estrangeiro</p>
      <p class="template__paragraph">
        No programa Hospede um Estrangeiro, incentivamos estudantes e colaboradores a hospedarem alunos intercambistas
        que venham cursar um período de estudos na Unijorge. O objetivo é permitir a imersão destes alunos na cultura
        local e incentivar o aprendizado da língua portuguesa. Além disso, os anfitriões contam com a oportunidade de
        conhecer culturas diferentes, aprender novo idiomas e construir uma rede de relacionamentos global.
      </p>

      <a href="https://www.unijorge.edu.br/diferenciais/escritorio-internacional/hospede-um-estrangeiro/index.html"
        target="_blank" class="template__button">Conferir</a>
    </div>
    -->
    <?php
      $groupBlockGringoFriend = get_field('bloco_gringo_amigo');
      $groupAboutGringoFriend = $groupBlockGringoFriend['sobre_o_projeto'];
      $titleAboutGringoFriend = $groupAboutGringoFriend['titulo'];
      $descriptionAboutGringoFriend = $groupAboutGringoFriend['descricao'];
      $groupInformationsAboutProject = $groupBlockGringoFriend['informacoes_sobre_o_projeto'];
      $titleInformationsAboutProject = $groupInformationsAboutProject['titulo'];
      $archiveFormInformationsAboutProject = $groupInformationsAboutProject['formulario']['url'];
      $archiveInformationsAdditionalInformationsAboutProject = $groupInformationsAboutProject['arquivo_de_informacoes']['url'];
      $archiveEditalInformationsAboutProject = $groupInformationsAboutProject['edital']['url'];
	  $emailInformationsAboutProject = $groupInformationsAboutProject['email'];
    ?>
    <div>
      <p class="template__subtitle"><?php echo $titleAboutGringoFriend;?></p>
      <p class="template__paragraph">
        <?php echo $descriptionAboutGringoFriend;?>
      </p>
    </div>

    <div class="template__gringo">
      <p class="template__text"><?php echo $titleInformationsAboutProject;?></p>
      <p class="template__paragraph">
        Preencha o formulário e encaminhe para <a href="mailto:<?php echo $emailInformationsAboutProject; ?>"
          class="template__link template__link--simple"><?php echo $emailInformationsAboutProject; ?></a>
        <a href="<?php echo $archiveFormInformationsAboutProject;?>" class="template__link">Formulário</a>
        <br />

        <!-- <div class="template__grid">
        <div>
          <p class="template__subtitle">Universidades Parceiras</p>
          <p class="template__paragraph">
            O Programa de Intercâmbio Acadêmico consta de oportunidades oferecidas aos alunos da UNIJORGE de realizarem
            estudos em programas acadêmicos em instituições parceiras no exterior, com reconhecimento das disciplinas
            cursadas conferido quando do retorno dos alunos à Instituição, a depender do desempenho destes estudantes
            durante o período de intercâmbio e do cumprimento adequado das cláusulas do Regulamento do Programa de
            Intercâmbio Acadêmico.
          </p>

          <a href="https://www.unijorge.edu.br/diferenciais/escritorio-internacional/universidades-parceiras/index.html"
            target="_blank" class="template__button">Conferir</a>
        </div>

        <div>
          <p class="template__subtitle">Intercâmbio Acadêmico</p>
          <p class="template__paragraph">
            O Programa de Intercâmbio Acadêmica oferece a todos os estudantes da UNIJORGE (alunos de graduação,
            licenciatura, curso tecnológico, pós-graduação, das modalidades presencial e EAD) a oportunidade de realizar
            estudos em programas acadêmicos de instituições parceiras no exterior, o reconhecimento das disciplinas
            cursadas em outro país poderá ser conferido quando do retorno dos estudantes à nossa Instituição, a depender
            do desempenho deste durante o período de intercâmbio e do cumprimento adequado das cláusulas do Regulamento
            do
            Programa de Intercâmbio Acadêmico.
          </p>

          <a href="https://www.unijorge.edu.br/diferenciais/escritorio-internacional/intercambio-academico/index.html"
            target="_blank" class="template__button">Conferir</a>
        </div>

        <div>
          <p class="template__subtitle">Intercâmbio de Férias</p>
          <p class="template__paragraph">
            O Programa de Intercâmbio de Férias da UJ consiste na oferta de minicursos internacionais realizados durante
            as férias, pelo período de um mês, com o intuito de proporcionar o aprendizado de um idioma, a experiência
            da
            vivência internacional, e a imersão em uma nova cultura.
          </p>

          <a href="https://www.unijorge.edu.br/diferenciais/escritorio-internacional/intercambio-de-ferias/index.html"
            target="_blank" class="template__button">Conferir</a>
        </div>

        <div>
          <p class="template__subtitle">Viagens Guiadas</p>
          <p class="template__paragraph">
            O Programa VIGA - Viagem Guiada consiste na realização de viagens curtas, com duração de até 15 dias, que
            são
            oferecidas durante o semestre letivo e guiadas por professores selecionados. Esse programa visa proporcionar
            ao aluno um conhecimento que vai além da sala de aula, ampliando o aprendizado a partir da vivência em uma
            realidade e cultura diferentes da nossa. Os alunos e professores que realizam a VIGA participam de
            palestras,
            cursos e visitas acadêmicas e empresarias, onde são abordados os conteúdos que estão atrelados ao projeto
            pedagógico dos cursos sob a óptica de outro país.
            Na Unijorge você também aprende fora da sala de aula!
          </p>

          <a href="https://www.unijorge.edu.br/diferenciais/escritorio-internacional/viagens-guiadas/index.html"
            target="_blank" class="template__button">Conferir</a>
        </div>

        <div>
          <p class="template__subtitle">Internacional Students</p>
          <p class="template__paragraph">
            Para realizar o Intercâmbio Acadêmico na Unijorge, é preciso que a sua universidade seja uma de nossas
            parceiras internacionais. Sua candidatura deverá ser emitida pela sua universidade, dentro dos prazos
            estabelecidos semestralmente, e divulgados ao representante do Departamento de Intercâmbio.
          </p>

          <a href="https://www.unijorge.edu.br/diferenciais/escritorio-internacional/internacional-students/index.html"
            target="_blank" class="template__button">Conferir</a>
        </div>

        <div>
          <p class="template__subtitle">Hospede um Estrangeiro</p>
          <p class="template__paragraph">
            No programa Hospede um Estrangeiro, incentivamos estudantes e colaboradores a hospedarem alunos
            intercambistas
            que venham cursar um período de estudos na Unijorge. O objetivo é permitir a imersão destes alunos na
            cultura
            local e incentivar o aprendizado da língua portuguesa. Além disso, os anfitriões contam com a oportunidade
            de
            conhecer culturas diferentes, aprender novo idiomas e construir uma rede de relacionamentos global.
          </p>

          <a href="https://www.unijorge.edu.br/diferenciais/escritorio-internacional/hospede-um-estrangeiro/index.html"
            target="_blank" class="template__button">Conferir</a>
        </div>

        <div>
          <p class="template__subtitle">#GringoAmigo</p>
          <p class="template__paragraph">
            Através do programa #GRINGOAMIGO, você poderá auxiliar um aluno internacional durante o seu período de
            intercâmbio na Unijorge, assessorando o estrangeiro durante o seu período de adaptação na instituição de
            ensino e na cidade.
            <br /><br />

            Participando do programa #GRINGOAMIGO, você estará ajudando a receber bem nossos alunos internacionais e, ao
            mesmo tempo, estará expandindo seus horizontes e conexões, seu mundo e perspectivas profissionais e pessoais
            ficará, certamente, muito mais ampliado e diversificado. Além disso, é uma ótima oportunidade para praticar
            e
            até mesmo aprender um novo idioma, viabilizando assim um convívio acadêmico internacionalizado dentro do
            campus.
          </p>
        </div>

        <div class="template__gringo">
          <p class="template__text">Quer ajudar um aluno internacional em sua adaptação?</p>
          <p class="template__paragraph">
            Preencha o formulário e encaminhe para <a href="#"
              class="template__link template__link--simple">internacional@unijorge.edu.br</a>
            <a href="https://www.unijorge.edu.br/conteudo/pub/001/cont/files/Formul%C3%A1rio%20de%20Cadastro%20-%20Hospede%20Um%20Estrangeiro_%20Atualizado(1).pdf"
              target="_blank" class="template__link">Formulário</a>
            <br />

            Ficou com alguma dúvida?
            <a href="https://www.unijorge.edu.br/conteudo/pub/001/cont/files/FAQ%20_Gringo%20amigo.pdf" target="_blank"
              class="template__link">Obter mais informações</a>
            <br />

            Conheça o Edital do Programa!
            <a href="https://www.unijorge.edu.br/conteudo/pub/001/cont/files/Edital%20%23GringoAmigo.pdf"
              target="_blank" class="template__link">Edital</a>
            <br />

          <p class="template__text">O gringo será o seu mais novo amigo!</p>
          </p>
        </div>


      </div>
    </div> -->
</section>
