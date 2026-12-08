<?php
  $groupTabAvaliationInstitutional = get_field('aba_-_avaliacao_institucional');
  $titleAvaliationInstitutional = $groupTabAvaliationInstitutional['titulo'];
  $imageAvaliationInstitutionalUrl = $groupTabAvaliationInstitutional['imagem']['url'];
  $imageAvaliationInstitutionalAltText = $groupTabAvaliationInstitutional['imagem']['alt'];
  $contentAvaliationInstituional = $groupTabAvaliationInstitutional['conteudo'];
?>

<div class="reviews">
  <div class="reviews__top">
    <h1 class="reviews__title"><?php echo $titleAvaliationInstitutional;?></h1>
    <img src="<?php echo $imageAvaliationInstitutionalUrl;?>" alt="<?php echo $imageAvaliationInstitutionalAltText;?>">
  </div>

  <div class="reviews__block template-wisiwig">
    <?php echo $contentAvaliationInstituional; ?>
  </div>


  <!-- <div class="reviews__block read-more" data-hide-text>
    <p class="reviews__header">
      Sinaes
    </p>

    <p class="reviews__text">
      O Sistema Nacional de Avaliação da Educação Superior (SINAES) foi instituído através da Lei 10.861, de 14 de abril
      de 2004, cujo objetivo é assegurar a avaliação integrando três modalidades:
    </p>

    <ul class="reviews__list list">
      <li class="list__item">Avaliação das Instituições de Ensino Superior (AVALIES) - composta pelo processo de
        auto-avaliação (coordenada pela Comissão Própria de Avaliação - CPA) e da avaliação externa (comissões
        designadas pelo Instituto Nacional de Estudos e Pesquisas Educacionais Anísio Teixeira - INEP).</li>
      <li class="list__item">Avaliação dos Cursos de Graduação (ACG) - associado ao processo de reconhecimento e
        renovação do reconhecimento, incluindo visitas in loco de Comissão Externa.</li>
      <li class="list__item">Avaliação de Desempenho dos Estudantes (ENADE) - utiliza procedimentos amostrais para
        selecionar alunos ingressantes e concluintes do curso.</li>
      <li class="list__item">A finalidade do SINAES é, portanto, construtiva e formativa, pois, ao envolver a comunidade
        acadêmica, cria e desenvolve a cultura de avaliação nas Instituições de Ensino Superior.</li>
    </ul>

    <span class="reviews__text">Legislações / Portarias</span>
    <a class="reviews__link" target="_blank"
      href="http://www.inep.gov.br/superior/avaliacao_institucional/legislacao.html">http://www.inep.gov.br</a>

    <span class="read-more__btn mobile-only" data-show-text>Leia mais +</span>
  </div>

  <div class="reviews__block read-more" data-hide-text>
    <p class="reviews__header">
      CPA
    </p>

    <p class="reviews__text">
      A Comissão Própria de Avaliação (CPA) tem por função coordenar e articular o processo de auto-avaliação da
      instituição.
      A composição da CPA conta com a participação de representantes da comunidade acadêmica (discente, docente,
      técnico-administrativo) e da sociedade civil.
      <br />
      Contato: <a href="mailto:cpa@unijroge.edu.br">cpa@unijroge.edu.br</a>
    </p>

    <p class="reviews__subtitle">Atual composição:</p>

    <ul class="reviews__list list list--cpa">
      <p class="list__title">Presidente:</p>
      <li class="list__item">Camila Magalhães Pigozzo</li>

      <p class="list__title">Representantes do Corpo Técnico Administrativo:</p>
      <li class="list__item">Patrícia Barbosa Abreu</li>
      <li class="list__item">Mauricio Mirando de Almeida</li>

      <p class="list__title">Representantes do corpo Docente Educação Presencial:</p>
      <li class="list__item">Joicelene Regina Lima da Paz</li>
      <li class="list__item">Rafael Cabral de Souza</li>

      <p class="list__title">Representantes do corpo Discente Educação Presencial:</p>
      <li class="list__item">Cissara Souza Santos</li>
      <li class="list__item">Sheila M. Call</li>

      <p class="list__title">Representantes do corpo Docente Educação a Distância:</p>
      <li class="list__item">Jaqueline Sampaio Schramm Mota</li>
      <li class="list__item">Lorene Paixão Sampaio</li>

      <p class="list__title">Representantes do corpo Discente Educação a Distância:</p>
      <li class="list__item">Evanice Mendes</li>
      <li class="list__item">Marcos Vinicius Viana</li>

      <p class="list__title">Representantes Egressos Educação Presencial:</p>
      <li class="list__item">Wagner Pereira Silva</li>
      <li class="list__item">Fábio Pereira de Sousa</li>

      <p class="list__title">Representantes Egressos Educação a Distância:</p>
      <li class="list__item">Marina Carla Cuco de Oliveira</li>
      <li class="list__item">Taise Evangelista Cruz</li>

      <p class="list__title">Representante da Sociedade Civil:</p>
      <li class="list__item">Paulo Roberto Dantas Oliveira</li>

    </ul>

    <span class="read-more__btn mobile-only" data-show-text>Leia mais +</span>
  </div>

  <div class="reviews__block read-more" data-hide-text>
    <p class="reviews__header">
      histórico
    </p>

    <p class="reviews__text">
      O Plano de Desenvolvimento Institucional (PDI) da Unijorge, elaborado em 2002, já indicava que a avaliação "é o
      ponto de partida para a reflexão permanente sobre as mudanças necessárias na instituição e, principalmente, na
      qualidade do ensino e da aprendizagem".
    </p>
    <p class="reviews__text">
      A partir deste diagnóstico, os representantes da comunidade, envolvidos no processo, analisam todas as evidências
      e propõem ações que venham a contribuir para a busca de maior qualidade acadêmica e institucional.
    </p>
    <p class="reviews__text">
      Ao longo dos anos, desde o início do desenvolvimento do processo de auto-avaliação, e de forma gradativa, a
      cultura da avaliação vem sendo assimilada. Hoje, pode ser afirmado que a auto-avaliação vem sendo compreendida
      como uma alavanca para o crescimento da instituição. Considerando que a auto-avaliação é uma realidade vivenciada
      no Unijorge há alguns anos, por meio de um processo que apresenta bons resultados, a CPA vem dando continuidade
      aos trabalhos, promovendo os ajustes advindo das dimensões do novo sistema, o SINAES.
    </p>

    <span class="read-more__btn mobile-only" data-show-text>Leia mais +</span>
  </div>

  <div class="reviews__block">
    <p class="reviews__header">
      Plano de Avaliação Institucional da UniJorge
    </p>

    <p class="reviews__text">
      Para a Unijorge a Avaliação Institucional parte de princípios norteadores como ser contínua e organizada, tendo
      foco nos processos coletivos, e não na avaliação do indivíduo. Logo, é criada uma cultura de avaliação em toda a
      instituição, focalizada na constante melhoria e renovação de suas atividades. Além disso, fornece à gestão
      institucional, ao poder público e à sociedade uma análise crítica e contínua da eficiência, eficácia e efetividade
      acadêmica da universidade.
    </p>
    <p class="reviews__text">
      O Plano de Avaliação Institucional é um "instrumento de política educacional" e, portanto, de sustentação da
      qualidade do ensino, que é realizado de maneira autônoma e integrada, com a participação ativa da comunidade
      acadêmica, através de suas instâncias representativas.
    </p>
  </div>

  <div class="reviews__block">
    <p class="reviews__header">
      Definição
    </p>

    <p class="reviews__text">
      A Avaliação Institucional é um trabalho permanente de reflexão sobre a prática universitária através de um
      processo interno de pesquisa e discussão, gerando instrumentos para o planejamento e gestão da Instituição de
      Ensino Superior (IES).
    </p>
    <p class="reviews__text">
      Dessa forma, a instituição acredita que a finalidade última da avaliação não seja classificar, nem tão pouco
      selecionar e excluir, mas que os resultados possam ser analisados a fim de que sejam propostos caminhos, metas,
      estratégias que vão ao encontro de nossas intenções educativas e responsabilidades sociais.
    </p>
  </div>

  <div class="reviews__block">
    <p class="reviews__header">
      Objetivos
    </p>

    <ul class="reviews__list list list--cpa">
      <li class="list__item">Conhecer as características organizativas e de funcionamento da instituição;</li>
      <li class="list__item">Identificar e diagnosticar seus problemas;</li>
      <li class="list__item">Rever e aperfeiçoar o projeto acadêmico e sócio-político da instituição;</li>
      <li class="list__item">Utilizar de modo ético, eficiente e relevante os recursos humanos e materiais da
        instituição;</li>
      <li class="list__item">Prestar contas à sociedade da consonância de suas ações com as demandas científicas e
        sociais da atualidade;</li>
      <li class="list__item">Promover, pelo estudo consciente e planejado, uma adequação da instituição às exigências de
        um mercado cada vez mais consciente e crítico;</li>
      <li class="list__item">Sugerir propostas de mudança e orientar a tomada de decisões, a fim de controlar e melhorar
        a qualidade da educação oferecida.</li>
    </ul>
  </div> -->
</div>