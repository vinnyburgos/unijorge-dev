<?php

function sendWebcallback(Leads $f){

  include 'lib/nusoap.php';

  //producao - UJ
  $client = new nusoap_client('http://crm-integ.ilumno.com:8050/WS_IntegrationUJA/WS_Integration.asmx?WSDL', 'WSDL');

  if($f->getOportunidade()=="PRE"){
	if($f->getModal()=="VIR"){
		$campana="7712";
	}if($f->getModal()=="SEMI"){
		$campana="7559";
	}if($f->getModal()=="PRES"){
		$campana="7539";
	}
    
  }else{

        if($f->getModal()=="PRES"  || $f->getModal()=="live learning"){
		$campana="7541";
	}if($f->getModal()=="VIR"){
		$campana="0";
	}

  }

  echo $f->getModal()."<br />";

  $params = array(
    'objRequestWCB' => array(
      'TIPODOC'=>'CPF',
      'IDENTIFICACION'=>$f->getCpf(),
      'NOMBRE'=>$f->getNome(),
      'CIUDAD'=>'Rio de Janeiro',
      'PROGRAMA'=>trim($f->getPrograma()),
      'TEL1'=>"55".$f->getDddCel().$f->getCel(),
      'MAIL'=>$f->getEmail(),
      'ORIGEN'=>$f->getOrigem(),
      'MODALIDAD'=>$f->getModal(),
      'SEDE'=> str_pad( $f->getCampus() ,3,"0", STR_PAD_LEFT),
      'LANDINGCONTENT'=>$f->landingContent,
      'LANDINGIP'=>$f->landingIP,
      'LANDINGMEDIUM'=>$f->landingMedium,
      'LANDINGSOURCE'=>$f->landingSource,
      'LANDINGTERM'=>$f->landingTerm,
      'FORMAINGRESOBR'=>$f->getFormaIngresso(),
      'CAMPANA'=>$campana,
      'CODIGOU'=>$f->getUniversidade(),
      /*'CONVENIO'=>$f->getEmpresa(),*/
      'TIPOPROGRAMA'=>$f->getTipoPrograma(),
      'TIPOOPORTUNIDAD'=>$f->getOportunidade(),
      'HABEASDATA'=>'N/A'
    )
  );

print_r($params);

  $result = $client->call('srvRegistroCallBack', array($params));
  $result2 = array_values($result);
  $msg = $result2[0]['Error'];
  $f->msgErro = $result2[0]['strGUID'];
  echo $msg;
  echo $f->msgErro;
  die();

  return $result;
  return $f->msgErro;
}


?>
