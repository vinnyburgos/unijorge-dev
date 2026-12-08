<?php

class LeadsDao extends Dao{

  public function gravar(Leads $f){


    $this->open($_SERVER['SERVER_NAME']);
    $this->con->beginTransaction();
    // iniciar banco

    // iniciar a query do banco SQL
    $stmt = $this->con->prepare("insert into leads_crm values(null,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

    $stmt->bindParam(1, $f->getNome());
    $stmt->bindParam(2, $f->getSobrenome());
    $stmt->bindParam(3, $f->getTipoDoc());
    $stmt->bindParam(4, $f->getCpf());
    $stmt->bindParam(5, $f->getEmail());
    $stmt->bindParam(6, $f->getCodPais());
    $tempFullCel = "55" . $f->getDddCel().$f->getCel();
    $stmt->bindParam(7, $tempFullCel);
    $stmt->bindParam(8, $f->getOportunidade());
    $stmt->bindParam(9, $f->getUniversidade());
    $stmt->bindParam(10, $f->getTipoPrograma());
    $stmt->bindParam(11, $f->getPrograma());
    $stmt->bindParam(12, $f->getModal());
    $stmt->bindParam(13, $f->getOrigem());
    $stmt->bindParam(14, $f->getServico());
    $stmt->bindParam(15, $f->getCarga());
    $stmt->bindParam(16, $f->getTurno());
    $stmt->bindParam(17, $f->getCampus());
    $stmt->bindParam(18, $f->getFormaIngresso());
    $stmt->bindParam(19, $f->getDataCadastro());
    $stmt->bindParam(20, $f->getMsgErro());

    $stmt->execute();

    $this->con->commit();
    return true;

  }

}

?>
