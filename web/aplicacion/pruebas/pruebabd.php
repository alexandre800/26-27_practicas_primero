<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

$barra=[
    ["TEXTO" => "inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "pruebas", "ENLACE" => "index.php"],
    ["TEXTO" => "prueba base datos", "ENLACE" => "pruebabd.php"]
];

//controlador
mysqli_report(MYSQLI_REPORT_OFF);

$usuario=getenv("MYSQL_USER");
$contrasenia=getenv("MYSQL_PASSWORD");
$servidor="localhost:3307";
$basedatos=getenv("MYSQL_DATABASE");

$bd=mysqli_connect($servidor, $usuario, $contrasenia, $basedatos);
if($bd->connect_errno){
    paginaError("no se ha podido conectar a la base de datos");
    exit;
}
$bd->set_charset("utf8");

$consulta=mysqli_query($bd, "SELECT * from persona");
$fila=mysqli_fetch_assoc();


//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("otra página", $barra);
cuerpo(); //llamo a la vista
finCuerpo();

// **********************************************************
//vista
function cabecera() {}

//vista
function cuerpo(){

    

}
