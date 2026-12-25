<?php
	// Los datos de la base de datos se leen de config_local.php, que no se sube al repo.
	function conecta_db() {
		$archivo = __DIR__ . '/config_local.php';
		if (!is_file($archivo)) {
			exit('Falta burbujita/config_local.php: copia config_local.example.php y rellena tus datos.');
		}
		$db = require $archivo;
		return mysqli_connect($db['host'], $db['usuario'], $db['password'], $db['base']);
	}
