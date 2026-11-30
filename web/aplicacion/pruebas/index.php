<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

$barra=[
    ["TEXTO" => "inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "pruebas", "ENLACE" => "index.php"]
];

//controlador
//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("2DAW APLICACION", $barra);
cuerpo(); //llamo a la vista
finCuerpo();

// **********************************************************
//vista
function cabecera() {}

//vista
function cuerpo(){
?>
    <br><br>
    Estamos en pruebas
    <a href="basicas.php">Funcionamiento básico</a>
    <a href="array.php">array</a>
    <a href="pasopar.php">paso parámetros</a>
    <a href="cadenas.php">cadenas</a>
    <a href="expresiones_regulares.php">expresiones regulares</a>
    <a href="index_funciones.php">funciones</a>
    <a href="clases.php">clases</a>
    <a href="pagformulario.php">formulario</a>
    <a href="cargaPagina.php">carga página</a>
    <a href="pruebaFicheros.php">prueba ficheros</a>
    <a href="pruebaImagen.php">prueba imagen</a>
    <a href="pruebaCookies.php">prueba cookies</a>
    <a href="pruebabd.php">prueba base datos</a>
<?php
}
