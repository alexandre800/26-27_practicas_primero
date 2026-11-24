<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

$barra=[
    ["TEXTO" => "inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "pruebas", "ENLACE" => "index.php"],
    ["TEXTO" => "prueba cookies", "ENLACE" => "pruebaCookies.php"]
];

//controlador
setcookie("numero", mt_rand(1,100), time()+60*60*24*2);
$valor = $_COOKIE["numero"];

session_start();//inicia la sesion
//$_SESSION["nombre"]="vicente";

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("prueba cookies", $barra);
cuerpo($valor); //llamo a la vista
finCuerpo();

// **********************************************************
//vista
function cabecera() {}

//vista
function cuerpo(int $valor){

    echo "Leído la cookie con valor $valor";

}
