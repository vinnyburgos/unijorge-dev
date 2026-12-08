<?php

// DATA ACCESS OBJECT

class Dao{

  /**
  *
  * @var PDO
  */

  protected $con;

  protected function open($server){
    if($server == "10.2.0.156"){
      $this->con = new PDO("mysql:host=localhost;dbname=bd_lab1", "lab_user", "TsimUJ981@#");
    }else if($server == "web.unijorge.edu.br"){
      $this->con = new PDO("mysql:host=localhost;dbname=bd_lab1", "lab_user", "TsimUJ981@#");
    }else if($server == "homolog.unijorge.edu.br"){
      $this->con = new PDO("mysql:host=localhost;dbname=bd_lab1", "lab_user", "TsimUJ981@#");
    }
  }
}

?>
