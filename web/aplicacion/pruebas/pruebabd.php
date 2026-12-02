<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

$barra = [
    ["TEXTO" => "inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "pruebas", "ENLACE" => "index.php"],
    ["TEXTO" => "prueba base datos", "ENLACE" => "pruebabd.php"]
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

//generar la consulta para una tabla
$sentSelect = "*";
$sentFrom = " personas";
$sentWhere = "";
$sentOrder = "nombre";

//compruebo si hay filtrado
if (isset($_POST["f"])) {
    $nombre = trim($_POST["nombre"]) ?? "";
    if ($nombre) {
        $nombre=mb_strtoupper($nombre);
        $sentWhere = " upper(nombre) regexp '.*$nombre*.'";
    }
}

$sentencia = "select $sentSelect " .
    "from $sentFrom ";
if ($sentWhere)
    $sentencia .= " where $sentWhere";
if ($sentOrder)
    $sentencia .= " order by $sentOrder";
//$consulta = mysqli_query($bd, $sentencia);

$consulta=mysqli_query($bd, "SELECT * from persona");
$filas = [];
while ($fila = mysqli_fetch_assoc($consulta)) {
    $fila["enlace"] = "<a href='pruebabd_abrir.php?id={$fila["id_persona"]}'>" .
        "<img src='../../imagenes/24x24/ver.png'></a>";

    $filas[] = $fila;
}

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("otra página", $barra);
cuerpo($filas); //llamo a la vista
finCuerpo();

// **********************************************************
//vista
function cabecera() {}

//vista
function cuerpo(array $f)
{

?>

    <br><br>
    Criterios de filtrado<br>
    <form method="post">
        nombre: <input type="text" name="nombre"><br>
        <input type="submit" value="filtrar" name="f">
    </form>
    <br><br>
    <table>
        <thead>
            <tr>
                <th>nombre</th>
                <th>direccion</th>
                <th>edad</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($f as $fila) {
                echo "<tr>";
                echo "<td>{$fila["nombre"]}";
                echo "<td>{$fila["enlace"]}";
                echo "</tr>" . PHP_EOL;
            }
            ?>
        </tbody>
    </table>
<?php

}
