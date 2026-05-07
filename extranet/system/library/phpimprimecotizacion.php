<?php  


require_once __DIR__ . '/phpword/Autoloader.php';

use PhpOffice\PhpWord\Autoloader;
use PhpOffice\PhpWord\Settings;

error_reporting(E_ALL);
define('CLI', (PHP_SAPI == 'cli') ? true : false);
define('EOL', CLI ? PHP_EOL : '<br />');
define('SCRIPT_FILENAME', basename($_SERVER['SCRIPT_FILENAME'], '.php'));
define('IS_INDEX', SCRIPT_FILENAME == 'index');

Autoloader::register();
Settings::loadConfig();

class Phpimprimecotizacion{
   
   public function generadocumentocotizacion($cotizacion)
   {
   	

   $source="view/cotizaciones/plantillas/plantillafinal2.docx";
    
	 $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor($source);

    /*
    echo "<pre>";
    print_r($cotizacion);
    return;
    echo "</pre>";*/
    

   $templateProcessor->setValue('fechacotizacion', htmlspecialchars($cotizacion['fechacotizacion'])); // On section/content
   $templateProcessor->setValue('clientecotizacion', htmlspecialchars($cotizacion['clientecotizacion'])); // On footer
   $templateProcessor->setValue('contactocotizacion', htmlspecialchars($cotizacion['contactocotizacion'])); // On header
   $templateProcessor->setValue('codigocotizacion', htmlspecialchars($cotizacion['codigo'])); // On header
   $templateProcessor->setValue('condicionpago', htmlspecialchars($cotizacion['condicionpago'])); // On header
   
	
    $detalle_cotizacion=$cotizacion['detalle_cotizacion'];
    
    $templateProcessor->cloneRow('tipounidad',$cotizacion['count']);
    $count=1;
    $cotizacion['moneda'];
    if($cotizacion['moneda']==='SOL')
      $moneda="S./";
    else if($cotizacion['moneda']==='DOL')
      $moneda="USD $";
 
    foreach ($detalle_cotizacion as $key => $value) {
      if(strlen($value['idtipounidad'])>0){
      
      $templateProcessor->setValue('ruta#'.$count, htmlspecialchars($value['ruta']));	
    	$templateProcessor->setValue('tipounidad#'.$count, htmlspecialchars($value['tipounidad']));	
	    $templateProcessor->setValue('cantidad#'.$count, htmlspecialchars($value['cantidad']));
      $templateProcessor->setValue('descripcion#'.$count, htmlspecialchars($value['descripcioncarga']));
      $templateProcessor->setValue('preciou#'.$count, htmlspecialchars($value['preciounitario']));
      $templateProcessor->setValue('preciot#'.$count, htmlspecialchars($value['preciototal']));
      $templateProcessor->setValue('moneda#'.$count, htmlspecialchars($moneda));
	    $count++;
	    }
    }

    $templateProcessor->setValue('totalcotizacion', htmlspecialchars($cotizacion['total'])); 
    $templateProcessor->setValue('moneda', htmlspecialchars($moneda));
	
    //$templateProcessor->setValue('ruta', htmlspecialchars($cotizacion['ruta'])); 


 
    $ruta='../cotizaciones/'.$cotizacion['idcotizacion'].".docx";
	  $templateProcessor->saveAs($ruta);
	
	

    return $ruta;
   }

   

}
