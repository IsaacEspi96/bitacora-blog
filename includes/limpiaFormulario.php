<?php

function limpiaFormulario($respuestas){
	foreach ($respuestas as $clave => $valor){
		$respuestas[$clave] = htmlspecialchars($valor, ENT_QUOTES);
		// htmlspecialchars transorma los caracteres a su version HTML, para evitar que el usuario escriba código
		// ENT_QUOTES también transforma las comillas
	};

	return $respuestas;
}

?>