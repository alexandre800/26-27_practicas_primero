<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

$barra = [
    ["TEXTO" => "inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "pruebas", "ENLACE" => "index.php"],
    ["TEXTO" => "prueba base datos abrir", "ENLACE" => "pruebabd_abrir.php"]
];

//controlador
mysqli_report(MYSQLI_REPORT_OFF);

$usuario = getenv("MYSQL_USER");
$contrasenia = getenv("MYSQL_PASSWORD");
$servidor = getenv("MYSQL_SERVIDOR");
$basedatos = getenv("MYSQL_DATABASE");

$bd = mysqli_connect($servidor, $usuario, $contrasenia, $basedatos);
if ($bd->connect_errno) {
    paginaError("no se ha podido conectar a la base de datos");
    exit;
}
$bd->set_charset("utf8");

$id=intval($_GET["id"])??-1;
if($id==-1){
    paginaError("No se ha indicado la persona");
    exit;
}

//verifico que existe la persona
$sentencia="select * from persona where id_persona=$id";
$consulta=mysqli_query($bd, $sentencia);
if(!$consulta){
    paginaError("Error en la base de datos");
    exit;
}

//obtener la fila
$fila=$consulta->fetch_assoc();

//generar la consulta para una tabla
if(!$fila){
    paginaError("No se encuentra la persona");
    exit;
}

//fecha formato americano -> español

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("pruebabd:abrir", $barra);
cuerpo($fila);
finCuerpo();

// **********************************************************
//vista
function cabecera() {}

//vista
function cuerpo(array $f)
{

?>

    <br><br>
    PERSONA <br>
    NOMBRE: <?= htmlspecialchars($f["nombre"]) ?>
<?php

}
