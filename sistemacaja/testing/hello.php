<?php

define('EXTRANETSERVICIO', 'https://extranetservicio.hagemsa.org/api');

function testSettlement($data){
		$id = isset($data['idmanifiesto']) ? $data['idmanifiesto'] : '';
		$curl = curl_init(EXTRANETSERVICIO . "/manifests/{$id}/settlements");
		curl_setopt($curl, CURLOPT_POST, true);
		curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
		curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

		$response = curl_exec($curl);
		$error = curl_error($curl);
		$status = curl_getinfo($curl, CURLINFO_HTTP_CODE);

		curl_close($curl);

		if ($error || $status >= 500) {
			return ['success' => false, 'message' => 'extranetservicio no disponible'];
		}

		$decoded = json_decode($response, true);

		if (!isset($decoded['success']) || !isset($decoded['message'])) {
			return ['success' => false, 'message' => 'Respuesta inválida del servicio'];
		}

		return ['success' => (bool)$decoded['success'], 'message' => $decoded['message']];
}

testSettlement([
	'idmanifiesto' => 155538,
]);