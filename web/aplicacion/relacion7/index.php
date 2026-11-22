<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(dirname(__FILE__) . "/../../scripts/librerias/validacion.php");

$barra = [
    ["TEXTO" => "Inicio", "ENLACE" => "../../index.php"],
    ["TEXTO" => "Relación 7", "ENLACE" => "index.php"]
];


//cargar puntos del fichero
if (!file_exists($ficheroPuntos)) {
    touch($ficheroPuntos);//crearlo si n o existe
}

guardarFichero($arrayPuntos, $ficheroPuntos);

//crear imagen si no existe
if (!file_exists($nombreImagen)) {
    generarImagen($arrayPuntos, $nombreImagen);
}

$punto = new Punto(0, 0, "black", 1);
$errores = [];

//añadir punto
if (isset($_POST["cr"])) {

    $x = $_POST["x"] ?? 0;
    if (validaEntero($x, 0, 500, 0))
        $punto->setX($x);
    else
        $errores["X"][] = "Debe ser un entero entre 0 y 500";

    $y = $_POST["y"] ?? 0;
    if (validaEntero($y, 0, 500, 0))
        $punto->setY($y);
    else
        $errores["Y"][] = "Debe ser un entero entre 0 y 500";

    $color = $_POST["color"] ?? "";
    if (!$punto->setColor($color))
        $errores["color"][] = "Debe elegir un color";

    $grosor = $_POST["grosor"] ?? 0;
    if (!$punto->setGrosor($grosor))
        $errores["grosor"][] = "Debe elegir un grosor";

    //si no hay errores, se guarda el punto en el array
    //y en el fichero, y se genera la imagen
    if (empty($errores)) {

        $arrayPuntos[] = $punto;
        guardarPuntos($arrayPuntos, $ficheroPuntos);
        generarImagen($arrayPuntos, $nombreImagen);
    }
}

//borrar un punto del select
if (isset($_POST["borrar"])) {

    $puntoBorrar = 0;
    if(isset($_POST["borrarSelect"]))
        $puntoBorrar = $_POST["borrarSelect"];
    else
        $errores["borrado"][]="No hay puntos que borrar";

    if (!$errores) {
        array_splice($arrayPuntos, $puntoBorrar, 1);

        guardarPuntos($arrayPuntos, $ficheroPuntos);
        generarImagen($arrayPuntos, $nombreImagen);
    }
}

//añdir puntos desde fichero
if (isset($_POST["addFichero"])) {

    //recojo el fichero
    $erroresFichero = false;
    if ($_FILES["archivo"]["error"] == UPLOAD_ERR_NO_FILE) {
        $errores["archivo"][] = "no se ha indicado fichero";
        $erroresFichero = true;
    }

    //compruebo si hay errores en la subida
    if (!$erroresFichero && $_FILES["archivo"]["error"] != 0) {
        $errores["archivo"][] = "El fichero indicado no es correcto";
        $erroresFichero = true;
    }

    //compruebo el tipo de fichero
    if (!$erroresFichero) {
        $extension = mb_strtolower(pathinfo($_FILES["archivo"]["name"], PATHINFO_EXTENSION));

        if ($extension != "dat") {
            $erroresFichero = true;
            $errores["archivo"][] = "Solo se permiten archivos .dat";
        }
    }

    if (!$errores) {
        $lineas = file($_FILES["archivo"]["tmp_name"], FILE_IGNORE_NEW_LINES);
        escribirAFichero($ficheroPuntos, $lineas);
    }

    guardarFichero($arrayPuntos, $ficheroPuntos);
    generarImagen($arrayPuntos, $nombreImagen);
}

//vista
inicioCabecera("RELACION 7");
cabecera();
finCabecera();
inicioCuerpo("Relación 7", $barra);
cuerpo($arrayPuntos, $errores, $nombreImagen);
finCuerpo();

function cabecera() {}

function cuerpo(array $arrayPuntos, array $errores, string $nombreImagen)
{

?>

    <!--formulario para añadir un punto-->
    <form action="" method="post">

        X:<input type="number" name="x" value="<?= $_POST["x"] ?? 0 ?>">
        <?php
        //los errores se muestran al lado del elemento que ha dado error
        if (isset($errores["X"])) {
            echo "<span style='color:red'>{$errores["X"][0]}</span>";
        }
        ?><br><br>

        Y:<input type="number" name="y" value="<?= $_POST["y"] ?? 0 ?>">
        <?php
        if (isset($errores["Y"])) {
            echo "<span style='color:red'>{$errores["Y"][0]}</span>";
        }
        ?><br><br>

        Color:
        <select name="color">
            <option value="">Seleccione color</option>
            <option value="black">Negro</option>
            <option value="red">Rojo</option>
            <option value="blue">Azul</option>
            <option value="green">Verde</option>
        </select>
        <?php
        if (isset($errores["color"])) {
            echo "<span style='color:red'>{$errores["color"][0]}</span>";
        }
        ?><br><br>

        Grosor:
        <input type="radio" name="grosor" value="1"> Fino
        <input type="radio" name="grosor" value="2"> Medio
        <input type="radio" name="grosor" value="3"> Gordo
        <?php
        if (isset($errores["grosor"])) {
            echo "<span style='color:red'>{$errores["grosor"][0]}</span>";
        }
        ?><br><br>

        <input type="submit" name="cr" value="Crear punto">

    </form>
    <br>

    <!--formulario que borra un punto-->
    <form action="index.php" method="post">
        <select name="borrarSelect">
            <?php
            foreach ($arrayPuntos as $clave => $punto) {
                echo "<option value='{$clave}'>" . ($clave + 1) . "-> X: " . $punto->getX() . "; " .
                    "Y: " . $punto->getY() . "; " .
                    "Color: " . $punto->getColor() . "; " .
                    "Grosor: " . $punto->getGrosor() . "</option>";
            }
            ?>
        </select>
        <input type="submit" name="borrar" value="Borrar punto">
        <?php
        if (isset($errores["borrado"])) {
            echo "<span style='color:red'>{$errores["borrado"][0]}</span>";
        }
        ?>
    </form>
    <br>

    <!--formulario para añadir puntos desde un fichero-->
    <form action="index.php" method="post" enctype="multipart/form-data">
        <input name="archivo" type="file"><br>
        <input type="submit" name="addFichero" value="Añadir puntos desde fichero">
        <?php
        if (isset($errores["archivo"])) {
            echo "<span style='color:red'>{$errores["archivo"][0]}</span>";
        }
        ?>
    </form>
    <br>

    <!--formulario que lleva a imagen.php para descargar la imagen con puntos-->
    <form action="imagen.php" method="post">
        <input type="submit" name="descargar" value="Descargar imagen">
    </form>
    <br>

    <!--muestra los puntos con sus propiedades en un textarea-->
    <textarea rows="10" cols="60" readonly><?php
                                            foreach ($arrayPuntos as $punto) {

                                                echo "Coordenada X: " . $punto->getX() . "; " .
                                                    "Coordenada Y: " . $punto->getY() . "; " .
                                                    "Color: " . $punto->getColor() . "; " .
                                                    "Grosor: " . $punto->getGrosor() .
                                                    "\n";
                                            }
                                            ?>
    </textarea><br><br>

    <!--hace falta poner el tiempo para que no muestre una versión antigua de la imagen
    y la muestre siempre actualizada-->
    <img src="<?= $nombreImagen . '?' . time() ?>" alt="Puntos">

<?php
}

/**
 * Guardar puntos del fichero al array
 *
 * @param array $arrayPuntos -> se pasa por referencia, se 
 * actualiza al recibir datos del fichero
 * @param string $fichero -> ruta del fichero
 * @return void
 */
function guardarFichero(array &$arrayPuntos, string $fichero): void
{

    $lineas = file($fichero, FILE_IGNORE_NEW_LINES);
    $arrayPuntos = [];

    foreach ($lineas as $linea) {

        $datos = explode(";", $linea);
        if (count($datos) == 4) {

            $arrayPuntos[] = new Punto(
                (int)trim($datos[0]),
                (int)trim($datos[1]),
                trim($datos[2]),
                (int)trim($datos[3])
            );
        }
    }
}

/**
 * Guardar puntos del array al fichero
 *
 * @param array $arrayPuntos
 * @param string $fichero
 * @return void
 */
function guardarPuntos(array $arrayPuntos, string $fichero): void
{

    $contenido = "";

    foreach ($arrayPuntos as $punto) {

        $contenido .= $punto->getX() . ";" . $punto->getY() . ";" .
            $punto->getColor() . ";" . $punto->getGrosor() . PHP_EOL;
    }

    file_put_contents($fichero, $contenido);
}

/**
 * Genera la imagen con los puntos del array
 *
 * @param array $arrayPuntos
 * @param string $nombreImagen
 * @return void
 */
function generarImagen(array $arrayPuntos, string $nombreImagen): void
{

    $img = imagecreatetruecolor(500, 500);//define imagen

    //define colores
    $blanco = imagecolorallocate($img, 255, 255, 255);
    $negro = imagecolorallocate($img, 0, 0, 0);

    imagefill($img, 0, 0, $blanco);//rellena todo de blanco
    imagerectangle($img, 0, 0, 499, 499, $negro);//crea un cuadrado negro

    foreach ($arrayPuntos as $punto) {

        //saca el color de cada punto
        $rgb = Punto::COLORES[$punto->getColor()]["rgb"];
        $color = imagecolorallocate($img, $rgb[0], $rgb[1], $rgb[2]);

        //se multiplica por 6 el grosor para que sea más visible
        $tam = $punto->getGrosor() * 6;

        //crea un pequeño círculo representando el punto
        imagefilledellipse($img, $punto->getX(), $punto->getY(), $tam, $tam, $color);
    }

    //crea la imagen en la ruta $nombreImagen
    imagejpeg($img, $nombreImagen);
}

/**
 * funcion para escribir en un fichero
 * @param string $fichero-> ruta del fichero
 * @param mixed $lineas-> valores
 * @return void 
 */
function escribirAFichero(string $fichero, array $lineas)
{

    $contenido="";
    //se recorre el array con los datos
    foreach ($lineas as $linea) {
        $datos = explode(";", $linea);
        if (count($datos) == 4) {

            $contenido .=
                trim($datos[0]).";".
                (int)trim($datos[1]).";".
                trim($datos[2]).";".
                (int)trim($datos[3]) . PHP_EOL;
        }
    }

    //con FILE_APPEND no sobreescribe lo que había antes en el fichero
    file_put_contents($fichero, $contenido, FILE_APPEND);

}
