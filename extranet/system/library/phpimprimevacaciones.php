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

class Phpimprimevacaciones{
   
   public function generadocumentovacaciones($vacaciones=array())
   {
  	

   $source="view/vacaciones/plantillas/plantillafinal.docx";
    
	$templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor($source);
   $templateProcessor->setValue('empleado', htmlspecialchars($vacaciones['empleado'])); // On section/content
   $templateProcessor->setValue('empleadocargo', htmlspecialchars($vacaciones['empleadocargo'])); // On footer
   $templateProcessor->setValue('fechadocumento', htmlspecialchars($vacaciones['fechadocumento'])); // On header
   $templateProcessor->setValue('fechainicioperiodo', htmlspecialchars($vacaciones['fechainicioperiodo'])); // On header
   $templateProcessor->setValue('fechafinperiodo', htmlspecialchars($vacaciones['fechafinperiodo'])); // On header
   $templateProcessor->setValue('dias', htmlspecialchars($vacaciones['dias'])); // On header
   $templateProcessor->setValue('fechainiciovacaciones', htmlspecialchars($vacaciones['fechainiciovacaciones'])); // On header
   $templateProcessor->setValue('fechafinvacaciones', htmlspecialchars($vacaciones['fechafinvacaciones'])); // On header
   $templateProcessor->setValue('referencia', htmlspecialchars($vacaciones['referencia'])); // On header
   $templateProcessor->setValue('fechareincorporacion', htmlspecialchars($vacaciones['fechareincorporacion'])); // On header
	
   
 
   $ruta='../vacaciones/'.$vacaciones['referencia'].".docx";
	 $templateProcessor->saveAs($ruta);
	
	

    return $ruta;
   }

   

}
