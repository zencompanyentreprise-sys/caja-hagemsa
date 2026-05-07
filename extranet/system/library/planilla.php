<?php
Class ModelModRRHHPlanilla extends Model {

	public function agregarPlanillaCabecera($planillaCabecera){
		$iduser=$this->user->getId();
		$fechaCreacion=date("Y-m-d h:i:s");

		$sql="INSERT INTO ochg_pl_planilla
			  SET mes = " . ((strlen($planillaCabecera['mes'])>0) ? 
										"'" . $this->db->escape($planillaCabecera['mes']) . "'" : "''") . "
			  	  ,	anio = " . ((strlen($planillaCabecera['anio'])>0) ? 
										"'" . $this->db->escape($planillaCabecera['anio']) . "'" : "''") . "
			  	  ,	rmv = " . ((strlen($planillaCabecera['rmv'])>0) ? 
										"'" . $this->db->escape($planillaCabecera['rmv']) . "'" : "''") . "
			  	  ,	uit = " . ((strlen($planillaCabecera['uit'])>0) ? 
										"'" . $this->db->escape($planillaCabecera['uit']) . "'" : "''") . "
			  	  ,	essalud = " . ((strlen($planillaCabecera['essalud'])>0) ? 
										"'" . $this->db->escape($planillaCabecera['essalud']) . "'" : "''") . "
			  	  ,	eps = " . ((strlen($planillaCabecera['eps'])>0) ? 
										"'" . $this->db->escape($planillaCabecera['eps']) . "'" : "''") . "
			  	  ,	remmaxaseg = " . ((strlen($planillaCabecera['remmaxaseg'])>0) ? 
										"'" . $this->db->escape($planillaCabecera['remmaxaseg']) . "'" : "''") . "
			  	  ,	estado = 1" . "" . "
			  	  ,	idtipoplanilla = " . ((strlen($planillaCabecera['idtipoplanilla'])>0) ? 
										"'" . $this->db->escape($planillaCabecera['idtipoplanilla']) . "'" : "''") . "
			  	  ,	fechacreacion = '" . $fechaCreacion . "'
			  	  ,	fechamodificacion = '" . $fechaCreacion . "'
			  	  ,	usuariocreador = " . $iduser . "
			  	  ,	usuariomodificador = " . $iduser;
		// echo $sql;
		$this->db->query($sql);                
        $resultado=$this->db->getLastId();
        return $resultado;
	}

	public function modificarPlanillaCabecera($planillaCabecera){
		$iduser=$this->user->getId();
		$fechaModificacion=date("Y-m-d h:i:s");
		$sql="UPDATE ochg_pl_planilla
			  SET mes = " . ((strlen($planillaCabecera['mes'])>0) ? 
										"'" . $this->db->escape($planillaCabecera['mes']) . "'" : "mes") . "
				  ,	anio = " . ((strlen($planillaCabecera['anio'])>0) ? 
											"'" . $this->db->escape($planillaCabecera['anio']) . "'" : "anio") . "
			  	  ,	rmv = " . ((strlen($planillaCabecera['rmv'])>0) ? 
										"'" . $this->db->escape($planillaCabecera['rmv']) . "'" : "rmv") . "
			  	  ,	uit = " . ((strlen($planillaCabecera['uit'])>0) ? 
										"'" . $this->db->escape($planillaCabecera['uit']) . "'" : "uit") . "
			  	  ,	essalud = " . ((strlen($planillaCabecera['essalud'])>0) ? 
										"'" . $this->db->escape($planillaCabecera['essalud']) . "'" : "essalud") . "
			  	  ,	eps = " . ((strlen($planillaCabecera['eps'])>0) ? 
										"'" . $this->db->escape($planillaCabecera['eps']) . "'" : "eps") . "
			  	  ,	remmaxaseg = " . ((strlen($planillaCabecera['remmaxaseg'])>0) ? 
										"'" . $this->db->escape($planillaCabecera['remmaxaseg']) . "'" : "remmaxaseg") . "
			  	  ,	estado = " . ((strlen($planillaCabecera['estado'])>0) ? 
										"'" . $this->db->escape($planillaCabecera['estado']) . "'" : "estado") . "
			  	  ,	idtipoplanilla = " . ((strlen($planillaCabecera['idtipoplanilla'])>0) ? 
										"'" . $this->db->escape($planillaCabecera['idtipoplanilla']) . "'" : "idtipoplanilla") . "
			  	  ,	fechacreacion = " . ((strlen($planillaCabecera['fechacreacion'])>0) ? 
										"'" . $this->db->escape($planillaCabecera['fechacreacion']) . "'" : "fechacreacion") . "
			  	  ,	fechamodificacion = '" . $fechaModificacion . "'
			  	  ,	usuariocreador = " . ((strlen($planillaCabecera['usuariocreador'])>0) ? 
										"'" . $this->db->escape($planillaCabecera['usuariocreador']) . "'" : "usuariocreador") . "
			  	  ,	usuariomodificador = " . $iduser .
			  	  " where idplanilla = " . $planillaCabecera['idplanilla'];
		// echo $sql;
		$this->db->query($sql);
	}

	public function agregarPlanillaDetalle($planillaDetalle){
		// $fechacreacion=date("Y-m-d h:i:s");

		$sql="INSERT INTO ochg_pl_planilladetalle
			  SET idempleado = " . ((strlen($planillaDetalle['idempleado'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['idempleado']) . "'" : "''") . "
			  	  ,	nombres = " . ((strlen($planillaDetalle['nombres'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['nombres']) . "'" : "''") . "
			  	  ,	apellidopaterno = " . ((strlen($planillaDetalle['apellidopaterno'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['apellidopaterno']) . "'" : "''") . "
			  	  ,	apellidomaterno = " . ((strlen($planillaDetalle['apellidomaterno'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['apellidomaterno']) . "'" : "''") . "
			  	  ,	numerodocumento = " . ((strlen($planillaDetalle['numerodocumento'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['numerodocumento']) . "'" : "''") . "
			  	  ,	idregimenpensionario = " . ((strlen($planillaDetalle['idregimenpensionario'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['idregimenpensionario']) . "'" : "''") . "
			  	  ,	tipocomision = " . ((strlen($planillaDetalle['tipocomision'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['tipocomision']) . "'" : "''") . "
			  	  ,	aporte = " . ((strlen($planillaDetalle['aporte'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['aporte']) . "'" : "''") . "
			  	  ,	comision = " . ((strlen($planillaDetalle['comision'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['comision']) . "'" : "''") . "
			  	  ,	seguro = " . ((strlen($planillaDetalle['seguro'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['seguro']) . "'" : "''") . "
			  	  ,	cuspp = " . ((strlen($planillaDetalle['cuspp'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['cuspp']) . "'" : "''") . "
			  	  ,	autogeneradoessalud = " . ((strlen($planillaDetalle['autogeneradoessalud'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['autogeneradoessalud']) . "'" : "''") . "
			  	  ,	idcargo = " . ((strlen($planillaDetalle['idcargo'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['idcargo']) . "'" : "''") . "
			  	  ,	segurodevida = " . ((strlen($planillaDetalle['segurodevida'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['segurodevida']) . "'" : "''") . "
			  	  ,	fechaingreso = " . ((($planillaDetalle['fechaingreso'] > 0)) ? 
										"'" . date_format(date_create(str_replace('/', '-', $planillaDetalle['fechaingreso'])), 'Y-m-d H:i') . "'" : "''") . "
			  	  ,	fechacese = " . ((($planillaDetalle['fechacese'] > 0)) ? 
										"'" . date_format(date_create(str_replace('/', '-', $planillaDetalle['fechacese'])), 'Y-m-d H:i') . "'" : "''") . "
			  	  ,	eps = " . ((strlen($planillaDetalle['eps'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['eps']) . "'" : "''") . "
			  	  ,	idempresafinancierapago = " . ((strlen($planillaDetalle['idempresafinancierapago'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['idempresafinancierapago']) . "'" : "''") . "
			  	  ,	idempresafinancieracts = " . ((strlen($planillaDetalle['idempresafinancieracts'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['idempresafinancieracts']) . "'" : "''") . "
			  	  ,	numcuentapago = " . ((strlen($planillaDetalle['numcuentapago'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['numcuentapago']) . "'" : "''") . "
			  	  ,	numcuentacts = " . ((strlen($planillaDetalle['numcuentacts'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['numcuentacts']) . "'" : "''") . "
			  	  ,	ct = " . ((strlen($planillaDetalle['ct'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['ct']) . "'" : "''") . "
			  	  ,	remuneracionbasica = " . ((strlen($planillaDetalle['remuneracionbasica'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['remuneracionbasica']) . "'" : "''") . "
			  	  ,	asignacionfamiliar = " . ((strlen($planillaDetalle['asignacionfamiliar'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['asignacionfamiliar']) . "'" : "''") . "
			  	  ,	totalingresosafectos = " . ((strlen($planillaDetalle['totalingresosafectos'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['totalingresosafectos']) . "'" : "''") . "
			  	  ,	remuneracompessalud = " . ((strlen($planillaDetalle['remuneracompessalud'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['remuneracompessalud']) . "'" : "''") . "
			  	  ,	totalingresosnoafectos = " . ((strlen($planillaDetalle['totalingresosnoafectos'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['totalingresosnoafectos']) . "'" : "''") . "
			  	  ,	totalingresosafmasnaf = " . ((strlen($planillaDetalle['totalingresosafmasnaf'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['totalingresosafmasnaf']) . "'" : "''") . "
			  	  ,	totaldescuentos = " . ((strlen($planillaDetalle['totaldescuentos'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['totaldescuentos']) . "'" : "''") . "
			  	  ,	totalretencion = " . ((strlen($planillaDetalle['totalretencion'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['totalretencion']) . "'" : "''") . "
			  	  ,	totalaportes = " . ((strlen($planillaDetalle['totalaportes'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['totalaportes']) . "'" : "''") . "
			  	  ,	netopagar = " . ((strlen($planillaDetalle['netopagar'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['netopagar']) . "'" : "''") . "
			  	  ,	idplanilla = " . ((strlen($planillaDetalle['idplanilla'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['idplanilla']) . "'" : "''");
		
		$this->db->query($sql);                
        $resultado=$this->db->getLastId();
        return $resultado;
	}

	public function modificarPlanillaDetalle($planillaDetalle) {

		$sql="UPDATE ochg_pl_planilladetalle
			  SET idempleado = " . ((strlen($planillaDetalle['idempleado'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['idempleado']) . "'" : "idempleado") . "
				  ,	nombres = " . ((strlen($planillaDetalle['nombres'])>0) ? 
											"'" . $this->db->escape($planillaDetalle['nombres']) . "'" : "nombres") . "
			  	  ,	apellidopaterno = " . ((strlen($planillaDetalle['apellidopaterno'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['apellidopaterno']) . "'" : "apellidopaterno") . "
			  	  ,	apellidomaterno = " . ((strlen($planillaDetalle['apellidomaterno'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['apellidomaterno']) . "'" : "apellidomaterno") . "
			  	  ,	numerodocumento = " . ((strlen($planillaDetalle['numerodocumento'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['numerodocumento']) . "'" : "numerodocumento") . "
			  	  ,	idregimenpensionario = " . ((strlen($planillaDetalle['idregimenpensionario'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['idregimenpensionario']) . "'" : "idregimenpensionario") . "
			  	  ,	tipocomision = " . ((strlen($planillaDetalle['tipocomision'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['tipocomision']) . "'" : "tipocomision") . "
			  	  ,	aporte = " . ((strlen($planillaDetalle['aporte'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['aporte']) . "'" : "aporte") . "
			  	  ,	comision = " . ((strlen($planillaDetalle['comision'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['comision']) . "'" : "comision") . "
			  	  ,	seguro = " . ((strlen($planillaDetalle['seguro'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['seguro']) . "'" : "seguro") . "
			  	  ,	cuspp = " . ((strlen($planillaDetalle['cuspp'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['cuspp']) . "'" : "cuspp") . "
			  	  ,	autogeneradoessalud = " . ((strlen($planillaDetalle['autogeneradoessalud'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['autogeneradoessalud']) . "'" : "autogeneradoessalud") . "
			  	  ,	idcargo = " . ((strlen($planillaDetalle['idcargo'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['idcargo']) . "'" : "idcargo") . "
			  	  ,	segurodevida = " . ((strlen($planillaDetalle['segurodevida'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['segurodevida']) . "'" : "segurodevida") . "
			  	  ,	fechaingreso = " . ((($planillaDetalle['fechaingreso'] > 0)) ? 
										"'" . date_format(date_create(str_replace('/', '-', $planillaDetalle['fechaingreso'])), 'Y-m-d H:i') . "'" : "fechaingreso") . "
			  	  ,	fechacese = " . ((($planillaDetalle['fechacese'] > 0)) ? 
										"'" . date_format(date_create(str_replace('/', '-', $planillaDetalle['fechacese'])), 'Y-m-d H:i') . "'" : "fechacese") . "
			  	  ,	eps = " . ((strlen($planillaDetalle['eps'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['eps']) . "'" : "eps") . "
			  	  ,	idempresafinancierapago = " . ((strlen($planillaDetalle['idempresafinancierapago'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['idempresafinancierapago']) . "'" : "idempresafinancierapago") . "
			  	  ,	idempresafinancieracts = " . ((strlen($planillaDetalle['idempresafinancieracts'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['idempresafinancieracts']) . "'" : "idempresafinancieracts") . "
			  	  ,	numcuentapago = " . ((strlen($planillaDetalle['numcuentapago'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['numcuentapago']) . "'" : "numcuentapago") . "
			  	  ,	numcuentacts = " . ((strlen($planillaDetalle['numcuentacts'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['numcuentacts']) . "'" : "numcuentacts") . "
			  	  ,	ct = " . ((strlen($planillaDetalle['ct'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['ct']) . "'" : "ct") . "
			  	  ,	remuneracionbasica = " . ((strlen($planillaDetalle['remuneracionbasica'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['remuneracionbasica']) . "'" : "remuneracionbasica") . "
			  	  ,	asignacionfamiliar = " . ((strlen($planillaDetalle['asignacionfamiliar'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['asignacionfamiliar']) . "'" : "asignacionfamiliar") . "
			  	  ,	totalingresosafectos = " . ((strlen($planillaDetalle['totalingresosafectos'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['totalingresosafectos']) . "'" : "totalingresosafectos") . "
			  	  ,	remuneracompessalud = " . ((strlen($planillaDetalle['remuneracompessalud'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['remuneracompessalud']) . "'" : "remuneracompessalud") . "
			  	  ,	totalingresosnoafectos = " . ((strlen($planillaDetalle['totalingresosnoafectos'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['totalingresosnoafectos']) . "'" : "totalingresosnoafectos") . "
			  	  ,	totalingresosafmasnaf = " . ((strlen($planillaDetalle['totalingresosafmasnaf'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['totalingresosafmasnaf']) . "'" : "totalingresosafmasnaf") . "
			  	  ,	totaldescuentos = " . ((strlen($planillaDetalle['totaldescuentos'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['totaldescuentos']) . "'" : "totaldescuentos") . "
			  	  ,	totalretencion = " . ((strlen($planillaDetalle['totalretencion'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['totalretencion']) . "'" : "totalretencion") . "
			  	  ,	totalaportes = " . ((strlen($planillaDetalle['totalaportes'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['totalaportes']) . "'" : "totalaportes") . "
			  	  ,	netopagar = " . ((strlen($planillaDetalle['netopagar'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['netopagar']) . "'" : "netopagar") . "
			  	  ,	idplanilla = " . ((strlen($planillaDetalle['idplanilla'])>0) ? 
										"'" . $this->db->escape($planillaDetalle['idplanilla']) . "'" : "idplanilla") .
			  	  " where idplanilladetalle = " . $planillaDetalle['idplanilladetalle'] ;
		// echo $sql;
		$this->db->query($sql);
	}

	public function buscarPlanillaDetalle($idplanilla, $idempleado)
	{
		# code...
		$sql =	"SELECT * FROM ochg_pl_planilladetalle WHERE idplanilla = " . $idplanilla . 
				" AND idempleado = " . $idempleado;
		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function eliminarPlanillaDetalle($idplanilladetalle = 0)
	{
		# code...
		$sql="	DELETE FROM ochg_pl_planilladetalle where idplanilladetalle = " . $idplanilladetalle;
		$this->db->query($sql);
	}

	public function agregarPlanillaConcepto($planillaConcepto){

		$sql="INSERT INTO ochg_pl_planillaconcepto
			  SET descripcion = " . ((strlen($planillaConcepto['descripcion'])>0) ? 
										"'" . $this->db->escape($planillaConcepto['descripcion']) . "'" : "''") . "
			  	  ,	valor = " . ((strlen($planillaConcepto['valor'])>0) ? 
										"'" . $this->db->escape($planillaConcepto['valor']) . "'" : "''") . "
			  	  ,	orden = " . ((strlen($planillaConcepto['orden'])>0) ? 
										"'" . $this->db->escape($planillaConcepto['orden']) . "'" : "''") . "
			  	  ,	cabecera = " . ((strlen($planillaConcepto['cabecera'])>0) ? 
										"'" . $this->db->escape($planillaConcepto['cabecera']) . "'" : "''") . "
			  	  ,	idplanilladetalle = " . ((strlen($planillaConcepto['idplanilladetalle'])>0) ? 
										"'" . $this->db->escape($planillaConcepto['idplanilladetalle']) . "'" : "''") . "
			  	  ,	idconcepto = " . ((strlen($planillaConcepto['idconcepto'])>0) ? 
										"'" . $this->db->escape($planillaConcepto['idconcepto']) . "'" : "''");
		
		$this->db->query($sql);                
        $resultado=$this->db->getLastId();
        return $resultado;
	}

	public function modificarPlanillaConcepto($planillaConcepto) {

		$sql="UPDATE ochg_pl_planillaconcepto
			  SET valor = " . ((strlen($planillaConcepto['valor'])>0) ? 
										"'" . $this->db->escape($planillaConcepto['valor']) . "'" : "valor") . "
			  	  ,	descripcion = " . ((strlen($planillaConcepto['descripcion'])>0) ? 
										"'" . $this->db->escape($planillaConcepto['descripcion']) . "'" : "descripcion") . "
			  	  ,	orden = " . ((strlen($planillaConcepto['orden'])>0) ? 
										"'" . $this->db->escape($planillaConcepto['orden']) . "'" : "orden") . "
			  	  ,	cabecera = " . ((strlen($planillaConcepto['cabecera'])>0) ? 
										"'" . $this->db->escape($planillaConcepto['cabecera']) . "'" : "cabecera") . "
			  	  ,	idplanilladetalle = " . ((strlen($planillaConcepto['idplanilladetalle'])>0) ? 
										"'" . $this->db->escape($planillaConcepto['idplanilladetalle']) . "'" : "idplanilladetalle") . "
			  	  ,	idconcepto = " . ((strlen($planillaConcepto['idconcepto'])>0) ? 
										"'" . $this->db->escape($planillaConcepto['idconcepto']) . "'" : "idconcepto") .
			  	  " where idplanillaconcepto = " . $planillaConcepto['idplanillaconcepto'] ;
		
		$this->db->query($sql);
	}

	public function eliminarPlanillaConceptoXidPlanillaDetalle($idplanilladetalle = 0)
	{
		# code...
		$sql="	DELETE FROM ochg_pl_planillaconcepto where idplanilladetalle = " . $idplanilladetalle;
		$this->db->query($sql);
	}

	public function eliminarPlanillaConcepto($idplanillaConcepto)
	{
		# code...
		$sql="	DELETE FROM ochg_pl_planillaconcepto where idplanillaConcepto = " . $idplanillaConcepto;
		$this->db->query($sql);
	}

	public function eliminarPlanillaConceptoXidConceptoXidPlanilla($idconcepto,$idplanilla)
	{
		# code...
		$sql="	DELETE from ochg_pl_planillaconcepto where idconcepto = " . $idconcepto .  " and idplanilladetalle in ( select idplanilladetalle from ochg_pl_planilladetalle where idplanilla = " . $idplanilla . " ) ";
		$this->db->query($sql);
	}

	public function listarConceptosXIdPlanilla($idplanilla = "NULL", $activo = "NULL",$eseditable="NULL")
	{
		# code...
		$sql="	SELECT DISTINCT pc.idconcepto, pc.cabecera
				FROM ochg_pl_planillaconcepto pc
				INNER JOIN ochg_pl_concepto co ON pc.idconcepto = co.idconcepto
				INNER JOIN ochg_pl_planilladetalle pd ON pd.idplanilladetalle = pc.idplanilladetalle
				WHERE pd.idplanilla = IFNULL( ". $idplanilla .", pd.idplanilla ) 
				and co.activo = IFNULL(" . $activo . ", co.activo)
				and co.eseditable = IFNULL(" . $eseditable . ", co.eseditable)";
		// echo $sql;
		$query = $this->db->query($sql);
		return $query->rows;
	}

	//Todo lo que es planilladiashoraslaborados no esta implementado porque se agrego manual

	public function agregarPlanillaDiasHorasLaborados($PlanillaDiasHorasLaborados){

		$sql="INSERT INTO ochg_pl_planilladiashoraslaborados
			  SET iddiashoraslaborales = " . ((strlen($PlanillaDiasHorasLaborados['iddiashoraslaborales'])>0) ? 
										"'" . $this->db->escape($PlanillaDiasHorasLaborados['iddiashoraslaborales']) . "'" : "''") . "
			  	  ,	idempleado = " . ((strlen($PlanillaDiasHorasLaborados['idempleado'])>0) ? 
										"'" . $this->db->escape($PlanillaDiasHorasLaborados['idempleado']) . "'" : "''") . "
			  	  ,	idplanilladetalle = " . ((strlen($PlanillaDiasHorasLaborados['idplanilladetalle'])>0) ? 
										"'" . $this->db->escape($PlanillaDiasHorasLaborados['idplanilladetalle']) . "'" : "''");
		
		$this->db->query($sql);                
        $resultado=$this->db->getLastId();
        return $resultado;
	}

	public function modificarPlanillaDiasHorasLaborados($PlanillaDiasHorasLaborados) {

		$sql="UPDATE ochg_pl_planilladiashoraslaborados
			  SET iddiashoraslaborales = " . ((strlen($PlanillaDiasHorasLaborados['iddiashoraslaborales'])>0) ? 
										"'" . $this->db->escape($PlanillaDiasHorasLaborados['iddiashoraslaborales']) . "'" : "iddiashoraslaborales") . "
			  	  ,	idempleado = " . ((strlen($PlanillaDiasHorasLaborados['idempleado'])>0) ? 
										"'" . $this->db->escape($PlanillaDiasHorasLaborados['idempleado']) . "'" : "idempleado") . "
			  	  ,	idplanilladetalle = " . ((strlen($PlanillaDiasHorasLaborados['idplanilladetalle'])>0) ? 
										"'" . $this->db->escape($PlanillaDiasHorasLaborados['idplanilladetalle']) . "'" : "idplanilladetalle") .
			  	  " where idplanilladiashoraslaborados = " . $PlanillaDiasHorasLaborados['idplanilladiashoraslaborados'] ;
		
		$this->db->query($sql);
	}

	public function eliminarPlanillaDiasHorasLaboradosXidPlanillaDetalle($idplanilladetalle = 0)
	{
		# code...
		$sql="	DELETE FROM ochg_pl_planilladiashoraslaborados where idplanilladetalle = " . $idplanilladetalle;
		$this->db->query($sql);
	}

	public function listarPlanillaCabeceraXidPlanilla($idplanilla = "null"){
		$sql="	SELECT 	pl.* , tp.*
				FROM 	ochg_pl_planilla pl
				INNER JOIN ochg_pl_tipoplanilla tp ON tp.idtipoplanilla = pl.idtipoplanilla
				WHERE 	idplanilla = IFNULL( ". $idplanilla .", idplanilla ) ";
		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function listarConceptos($activo = "null",$esEditable = "null"){
		$sql="	SELECT 	idconcepto
						, descripcion
						, valor
						, idtipoconcepto
						, afecto
						, orden
						, cabecera
						, eseditable
						, activo
				FROM 	ochg_pl_concepto 
				WHERE 	activo = IFNULL( ". $activo .", activo ) 
				AND eseditable = IFNULL( ". $esEditable . ", eseditable)";
		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function listarPlanillaConceptoXidPlanillaDetalle($idplanilladetalle = "NULL", $idconcepto ="NULL"){
		$sql="	SELECT 	pc.idplanillaconcepto
						, pc.descripcion
						, pc.valor
						, pc.orden
						, pc.cabecera
						, pc.idconcepto
						, pc.idplanilladetalle
						, co.idtipoconcepto
						, co.afecto
						, co.eseditable
				FROM 	ochg_pl_planillaconcepto pc
				INNER JOIN ochg_pl_concepto co ON pc.idconcepto = co.idconcepto
				WHERE	pc.idplanilladetalle = IFNULL( ". $idplanilladetalle .", pc.idplanilladetalle )
				AND pc.idconcepto = IFNULL( " . $idconcepto . ", pc.idconcepto)" ;
		// echo $sql;
		$query = $this->db->query($sql);
		return $query->rows;		
	}

	public function listarPlanillaConceptoXidPlanilla($idplanilla = "NULL"){
		$sql="	SELECT 	pc.idplanillaconcepto
						, pc.descripcion
						, pc.valor
						, pc.orden
						, pc.cabecera
						, pc.idconcepto
						, pc.idplanilladetalle
						, co.idtipoconcepto
						, co.afecto
						, co.eseditable
						, pd.idplanilla
				FROM 	ochg_pl_planillaconcepto pc
				INNER JOIN ochg_pl_concepto co ON pc.idconcepto = co.idconcepto
				INNER JOIN ochg_pl_planilladetalle pd ON pd.idplanilladetalle = pc.idplanilladetalle
				WHERE	pd.idplanilla = IFNULL( ". $idplanilla .", pd.idplanilla )";
		// echo $sql;
		$query = $this->db->query($sql);
		return $query->rows;		
	}

	public function listarEmpleadoXactivoXidEmpleado($activo="NULL",$idempleado = "NULL"){
		$sql="	SELECT 	em.idempleado
						, em.nombres
						, em.apellidopaterno
						, em.apellidomaterno
						, em.numerodocumento
						, dl.idregimenpensionario
						, dl.tipocomision
						, rp.aporte
						, rp.comision
						, rp.seguro
						, dl.cuspp
						, dl.autogeneradoessalud
						, dl.idcargo
						, 'segurodevida' AS segurodevida
						, DATE_FORMAT( co.fechaingreso,  '%d/%m/%Y' )  fechaingreso
						, DATE_FORMAT( co.fechacese,  '%d/%m/%Y' )  fechacese
						, dl.eps
						, dl.idempresafinancierapago
						, dl.idempresafinancieracts
						, dl.numcuentapago
						, dl.numcuentacts
						, dl.ct
						, dl.remuneracionbasica
						, dl.asignacionfamiliar
						, em.activo
				FROM ochg_pl_empleado em
				INNER JOIN ochg_pl_datoslaborales dl ON em.idempleado = dl.idempleado
				LEFT JOIN ochg_pl_contrato co ON co.idempleado = em.idempleado
				INNER JOIN ochg_pl_regimenpensionario rp ON dl.idregimenpensionario = rp.idregimenpensionario
				WHERE
				-- em.idempleado in (36, 55) AND
				em.activo = IFNULL( " . $activo . ", em.activo )
				and em.idempleado = IFNULL( ". $idempleado .", em.idempleado ) ";
		// echo $sql;
		$query = $this->db->query($sql);
		return $query->rows;		
	}

	public function listarPlanillaDetalleXidPlanilla($idplanilla = "null"){
		$sql="	SELECT DISTINCT	pd.idplanilladetalle
						, pd.idempleado
						, cu.cuenta
						, pd.nombres
						, pd.apellidopaterno
						, pd.apellidomaterno
						, td.numero doctipo
						, em.numerodocumento
						, DATE_FORMAT( em.fechanacimiento,  '%d/%m/%Y' )  fechanacimiento
						, pd.idregimenpensionario
						, rp.descripcionabreviada regpens
						, pd.tipocomision
						, pd.aporte
						, pd.comision
						, pd.seguro
						, pd.cuspp
						, pd.autogeneradoessalud
						, pd.idcargo
						, ca.descripcion cargo
						, ar.nombrearea area
						, pd.segurodevida
						, DATE_FORMAT( pd.fechaingreso,  '%d/%m/%Y' )  fechaingreso
						, DATE_FORMAT( pd.fechacese,  '%d/%m/%Y' )  fechacese
						, pd.eps
						, pd.idempresafinancierapago
						, ef.nombre entidadbancaria
						, pd.idempresafinancieracts
						, pd.numcuentapago
						, pd.numcuentacts
						, pd.ct
						, pd.remuneracionbasica
						, pd.asignacionfamiliar
						, CASE WHEN pd.asignacionfamiliar > 0 THEN 85 ELSE 0 END familiar
						, pd.totalingresosafectos
						, pd.remuneracompessalud
						, pd.totalingresosnoafectos
						, pd.totalingresosafmasnaf
						, pd.totaldescuentos
						, pd.totalretencion
						, pd.totalaportes
						, pd.netopagar						
				FROM ochg_pl_planilladetalle pd
				INNER JOIN ochg_pl_empleado em ON em.idempleado = pd.idempleado
				INNER JOIN ochg_pl_datoslaborales dl ON dl.idempleado = pd.idempleado
				-- INNER JOIN ochg_pl_planillaconcepto pc ON pc.idplanilladetalle = pd.idplanilladetalle
				LEFT JOIN ochg_pl_tipodocumento td ON td.idtipodocumento = em.idtipodocumento
				LEFT JOIN ochg_pl_regimenpensionario rp ON rp.idregimenpensionario = pd.idregimenpensionario
				LEFT JOIN ochg_pl_empresafinanciera ef ON ef.idempresafinanciera = pd.idempresafinancierapago
				LEFT JOIN ochg_pl_cargo ca ON ca.idcargo = dl.idcargo
				LEFT JOIN ochg_ge_area ar ON ar.idarea = dl.idarea
				LEFT JOIN ochg_ge_cuenta cu ON cu.idcuenta = dl.idcuenta
				WHERE 
				-- pd.idplanilladetalle in (36, 55 ) AND 
				pd.idplanilla = IFNULL( ". $idplanilla .", pd.idplanilla ) ";
		// echo $sql;
		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function listarPlanillaDetalleYconceptoXidPlanilla($idplanilla = "null"){
		$sql="	SELECT DISTINCT	pd.idplanilladetalle
						, pd.idempleado
						, pd.nombres
						, pd.apellidopaterno
						, pd.apellidomaterno
						, em.numerodocumento
						, DATE_FORMAT( em.fechanacimiento,  '%d/%m/%Y' )  fechanacimiento
						, pd.idregimenpensionario
						, pd.tipocomision
						, pd.aporte
						, pd.comision
						, pd.seguro
						, pd.cuspp
						, pd.autogeneradoessalud
						, pd.idcargo
						, pd.segurodevida
						, DATE_FORMAT( pd.fechaingreso,  '%d/%m/%Y' )  fechaingreso
						, DATE_FORMAT( pd.fechacese,  '%d/%m/%Y' )  fechacese
						, pd.eps
						, pd.idempresafinancierapago
						, pd.idempresafinancieracts
						, pd.numcuentapago
						, pd.numcuentacts
						, pd.ct
						, pd.remuneracionbasica
						, pd.asignacionfamiliar
						, pd.totalingresosafectos
						, pd.remuneracompessalud
						, pd.totalingresosnoafectos
						, pd.totalingresosafmasnaf
						, pd.totaldescuentos
						, pd.totalretencion
						, pd.totalaportes
						, pd.netopagar
						, cu.cuenta
						, ca.descripcion cargo
						, ar.nombrearea area
				FROM ochg_pl_planilladetalle pd
				INNER JOIN ochg_pl_empleado em ON em.idempleado = pd.idempleado
				INNER JOIN ochg_pl_datoslaborales dl ON dl.idempleado = pd.idempleado
				INNER JOIN ochg_pl_planillaconcepto pc ON pc.idplanilladetalle = pd.idplanilladetalle
				LEFT JOIN ochg_pl_cargo ca ON ca.idcargo = dl.idcargo
				LEFT JOIN ochg_ge_area ar ON ar.idarea = dl.idarea
				LEFT JOIN ochg_ge_cuenta cu ON cu.idcuenta = dl.idcuenta
				WHERE 
				-- pd.idplanilladetalle in ( 55 ) AND 
				pd.idplanilla = IFNULL( ". $idplanilla .", pd.idplanilla ) ";
		// echo $sql;
		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function listarPlanillaDiasHorasLaboradosXidEmpleado($idplanilladetalle = "NULL"){
		$sql="	SELECT 	pd.idplanilladiashoraslaborados
						, pd.idempleado
						, pd.idplanilladetalle
						, pd.DIASLABORADOS
						, pd.DIASDCSO
						, pd.DIASVACACIONES
						, pd.DIASSUSPENSION
						, pd.DIASDESCMEDICO
						, pd.DIASFALTAINJUSTIF
						, pd.PERMISOSGOCE
						, pd.DIASCOMPENSADOS
						, pd.DIASLICENXPATERN
						, pd.LICENCIACGOCE
						, pd.DIASSUBSIDIO
						, pd.TARDANZA
						, pd.HORASORDINARIAS
						, pd.HEDIASIMP25
						, pd.HEDIASIMP35
						, pd.HRDBL
				FROM ochg_pl_planilladiashoraslaborados pd
				WHERE pd.idplanilladetalle = IFNULL( ". $idplanilladetalle .", pd.idplanilladetalle ) ";
		// echo $sql;
		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function listarTipoPlanilla()
	{
		$sql="	SELECT 	*
				FROM ochg_pl_tipoplanilla";
		// echo $sql;
		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function buscarPlanilla($planilla)
	{
		$sql="	SELECT *
				FROM ochg_pl_planilla
				WHERE mes = IFNULL( ". $planilla['mes'] .", mes )
				AND	anio = IFNULL( ". $planilla['anio'] .", anio )
				AND	idtipoplanilla = IFNULL( ". $planilla['idtipoplanilla'] .", idtipoplanilla )";
		// echo $sql;
		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function guardarValorPlanillaConcepto($planillaConcepto)
	{
		# code...
		$sql="	UPDATE ochg_pl_planillaconcepto
				SET valor = " . $planillaConcepto['valor'] . "
				WHERE idplanilladetalle = " . $planillaConcepto['idplanilladetalle'] . "
				AND idconcepto = " . $planillaConcepto['idconcepto'];
		// echo $sql;
		$this->db->query($sql);
	}

	// Importacion TAREO *******************************

	public function agregardatossubidosexcel($datos)
	{
	    foreach ($datos as $key => $value) {
	        $subsql="";
			foreach ($value['datos'] as $key1 => $value1) {
				$subsql.=",".$key1. "='" . $value1."'";
			}
			if($value['idplanilladetalle']!="")
			{
			$sql="INSERT INTO ochg_pl_planilladiashoraslaborados SET idplanilladetalle='".$value['idplanilladetalle']."',idempleado='".$value['idempleado']."'".$subsql.";";
				$this->db->query($sql);
			echo $sql; 	
			}
	    }
	}

	public function eliminardatosPlanillaDiasHorasLaboradosXid($listado)
	{
	    $sql="DELETE FROM ochg_pl_planilladiashoraslaborados WHERE idplanilladetalle in ($listado)";
		$this->db->query($sql);
	}

	public function damelistadoidplanilladetallexidplanilla($idplanillaexcel)
	{
		$sql="SELECT idplanilladetalle FROM ochg_pl_planilladetalle WHERE idplanilla='$idplanillaexcel'";
	 	$query = $this->db->query($sql);
	 	return $query->rows;
	}

	public function damelistadodniempleados()
	{
		$sql="SELECT idempleado,numerodocumento FROM ochg_pl_empleado WHERE activo='1'";
		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function damelistadodetalleplanillaxidplanilla($idplanillaexcel)
	{
		$sql="SELECT idplanilladetalle, idempleado,numerodocumento FROM ochg_pl_planilladetalle WHERE idplanilla='$idplanillaexcel'";
		$query = $this->db->query($sql);
		return $query->rows;
	}
	// Importacion TAREO **************************************

	// Importacion COnceptos ***************************

	public function modificarValorConcepto($datos)
	{
	    foreach ($datos as $key => $value) {
	        
			if($value['idplanilladetalle']!="")
			{
			$sql="UPDATE ochg_pl_planillaconcepto SET valor='".$value['datos']['concepto']. "' where idconcepto = '" . $value['idconcepto'] . "' and idplanilladetalle = '" . $value['idplanilladetalle'] . "';" ;
			$this->db->query($sql);
			// echo $sql; 	
			}
	    }
	}
	// FIN Importacion Conceptos -*******************

	//Reporte 
	public function resumenplanilla($idplanilla="NULL")
	{
		$sql="SELECT T1.idplanilla 'idplanilla', count(1) 'totaltrabajadores',T2.nombre 'nombrebanco',sum(T1.netopagar) 'totalpagar' FROM `ochg_pl_planilladetalle` T1 inner join ochg_pl_empresafinanciera T2 ON (T1.idempresafinancierapago = T2.idempresafinanciera) where T1.idplanilla=IFNULL(". $idplanilla .", T1.idplanilla )  and T1.netopagar>0 group by T1.idplanilla,T1.idempresafinancierapago ";
       $query = $this->db->query($sql);
		return $query->rows;
	}

	public function resumenplanillacero($idplanilla="NULL")
	{
		$sql="SELECT T1.idplanilla 'idplanilla',count(1) 'totaltrabajadores',T2.nombre 'nombrebanco',sum(T1.netopagar) 'totalpagar' FROM `ochg_pl_planilladetalle` T1 inner join ochg_pl_empresafinanciera T2 ON (T1.idempresafinancierapago = T2.idempresafinanciera) where T1.idplanilla=IFNULL(". $idplanilla .", T1.idplanilla )  and T1.netopagar=0 group by T1.idplanilla,T1.idempresafinancierapago ";
       $query = $this->db->query($sql);
		return $query->rows;
	}

	public function resumenplanillanegativo($idplanilla="NULL")
	{
		$sql="SELECT T1.idplanilla 'idplanilla',count(1) 'totaltrabajadores',T2.nombre 'nombrebanco',sum(T1.netopagar) 'totalpagar' FROM `ochg_pl_planilladetalle` T1 inner join ochg_pl_empresafinanciera T2 ON (T1.idempresafinancierapago = T2.idempresafinanciera) where T1.idplanilla=IFNULL(". $idplanilla .", T1.idplanilla )  and T1.netopagar<0 group by T1.idplanilla,T1.idempresafinancierapago ";
       $query = $this->db->query($sql);
		return $query->rows;
	}
}
?>