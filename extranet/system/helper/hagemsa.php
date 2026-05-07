<?php

if (!function_exists('hg_restarfechasformatodmy')) {

	function hg_restarfechasformatodmy($fecha1,$fecha2) {

		$fechatmp1=DateTime::createFromFormat('d/m/Y',$fecha1);
	    $fechatmp2=DateTime::createFromFormat('d/m/Y',$fecha2);
	    $diff1=$fechatmp2->diff($fechatmp1);
    	return $diff1;

	}

}

if (!function_exists('hg_restarfechasformatoymd')) {

	function hg_restarfechasformatoymd($fecha1,$fecha2) {

		$fechatmp1=DateTime::createFromFormat('Y-m-d',$fecha1);
	    $fechatmp2=DateTime::createFromFormat('Y-m-d',$fecha2);
	    $diff1=$fechatmp2->diff($fechatmp1);
    	return $diff1;

	}

}

if (!function_exists('hg_fechadecodificar')) {

	function hg_fechadecodificar($fecha) {

		   $fechatmp1=DateTime::createFromFormat('d/m/Y',$fecha);
	       return $fechatmp1->format('Y-m-d');
	}
}

if (!function_exists('hg_fechacodificar')) {

	function hg_fechacodificar($fecha) {

		   $fechatmp1=DateTime::createFromFormat('Y-m-d',$fecha);
	       return $fechatmp1->format('d/m/Y');

	}

}

if (!function_exists('hg_fechaagregadias')) {

	function hg_fechaagregadias($fecha,$dias) {

		   $fechatmp1=DateTime::createFromFormat('d/m/Y',$fecha);
		   $fechatmp1->add(new DateInterval('P'.$dias.'D'));

	       return $fechatmp1->format('d/m/Y');

	}

}

if (!function_exists('hg_fechaagregadiasymd')) {

	function hg_fechaagregadiasymd($fecha,$dias) {

		   $fechatmp1=DateTime::createFromFormat('Y-m-d',$fecha);
		   $fechatmp1->add(new DateInterval('P'.$dias.'D'));

	       return $fechatmp1->format('Y-m-d');

	}
}

if (!function_exists('hg_fecharestardiasymd')) {

	function hg_fecharestardiasymd($fecha,$dias) {

		   $fechatmp1 = DateTime::createFromFormat('Y-m-d',$fecha);
		   $fechatmp1->sub(new DateInterval('P'.$dias.'D'));
		   //$fechatmp1->sub(new DateInterval('P10D'));

	       return $fechatmp1->format('Y-m-d');

	}
}

if (!function_exists('hg_fechadesdestrymd')) {

	function hg_fechadesdestrymd($fecha) {

		   $fechatmp1 = DateTime::createFromFormat('Y-m-d',$fecha);
	       return $fechatmp1->format('Y-m-d');
	}
}

if (!function_exists('hg_fechaagregarmesesymd')) {

	function hg_fechaagregarmesesymd($fecha, $meses) {

		   $fechatmp1 = DateTime::createFromFormat('Y-m-d', $fecha);
		   $fechatmp1->add(new DateInterval('P'.$meses.'M'));

	       return $fechatmp1->format('Y-m-d');

	}
}

if (!function_exists('hg_fecharestarmesesymd')) {

	function hg_fecharestarmesesymd($fecha, $meses) {

		   $fechatmp1 = DateTime::createFromFormat('Y-m-d', $fecha);
		   $fechatmp1->sub(new DateInterval('P'.$meses.'M'));

	       return $fechatmp1->format('Y-m-d');

	}
}