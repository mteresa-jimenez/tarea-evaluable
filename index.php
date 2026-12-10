<?php
    include __DIR__ . "/Vehiculo.class.php";

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Tarea evaluable</title>

        <link rel="stylesheet" href="./estilos.css">
    </head>
    <body>
       <h2 id = "titulo">Informe de vehículos</h2>
       
       <?php
            try {
                // Conectar
                $user = "root";
                $pass = "";
                $db = "stock_bbdd"; //nombre de mi base de datos
                $cadenaConexion = "mysql:host=localhost;dbname={$db};charset=utf8mb4";

                $opciones = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];
                $conexion = new PDO($cadenaConexion, $user, $pass, $opciones);

                echo "<h3 style='color: green'>Conectado :)</h3>";

                // Leemos datos de la base de datos
                $sql = "SELECT idVehiculo, fabricante, modelo, color, precio 
                        FROM vehiculo
                        ORDER BY fabricante, modelo, color";  

                $stmt = $conexion->query($sql);
                $lsVehiculos = $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Vehiculo::class);

                // Técnica del control de ruptura:
                // Declaramos las variables para hacer la ruptura por los grupos fabricante y modelo
                $fabricante = "";
                $modelo = "";

                $i = 0;
                $cantidadVehiculos = count($lsVehiculos);


                echo "<table>
                        <thead>
                            <tr class = 'titulo-columna'>
                                <th>Fabricante</th>
                                <th>Modelo</th>
                                <th>Color</th>
                                <th>Id Vehiculo</th>
                                <th>Precio</th>
                            </tr>
                        </thead>
                        <tbody>";

                $cuentaFabricantes = 0;
                $cuentaVehiculosGeneral = 0;
                $totalPrecioGeneral = 0;

                // Recorremos datos de la tabla vehículo
                while($i < $cantidadVehiculos) {
                    $vehiculo = $lsVehiculos[$i]; // obtenemos una fila de datos
                    $fabricante = $vehiculo->fabricante; // obtenemos fabricante
                    
                    $cuentaFabricantes++;  // aumentamos contador de fabricantes
                    $cuentaModelos = 0;
                    $totalPrecioFabricante = 0;
                    $cuentaVehiculosFabricante = 0;

                    // imprimimos el fabricante (5 columnas)
                    echo "<tr>
                            <td colspan = '5' class = 'fabricante'>{$fabricante}</td>
                          </tr>";

                    // añadimos los datos al grupo del fabricante
                    while( $i < $cantidadVehiculos && 
                           $lsVehiculos[$i]->fabricante == $fabricante ) {
                        $vehiculo = $lsVehiculos[$i];
                        $modelo = $vehiculo->modelo;

                        $cuentaModelos++;
                        $cuentaVehiculos = 0;
                        $totalPrecioModelo = 0;


                        echo "<tr>
                                <td></td>
                                <td colspan = '4' class = 'modelo'>{$modelo}</td>
                             </tr>";

                        while( $i < $cantidadVehiculos && 
                               $lsVehiculos[$i]->fabricante == $fabricante &&
                               $lsVehiculos[$i]->modelo ==  $modelo) {
                            $vehiculo = $lsVehiculos[$i];
                            $precio = $vehiculo->precio;

                            $cuentaVehiculos++;
                            $cuentaVehiculosFabricante++;
                            $cuentaVehiculosGeneral++;

                            $totalPrecioModelo += $precio;
                            $totalPrecioFabricante += $precio;
                            $totalPrecioGeneral += $precio;

                            // imprimimos color, id y precio
                            echo "<tr>
                                    <td colspan = '2'></td>
                                    <td class = 'color'>{$vehiculo->color}</td>
                                    <td class = 'id'>{$vehiculo->idVehiculo}</td>
                                    <td class = 'precio'>{$precio} €</td>
                                  </tr>";
                                  
                            $i++;
                        }
                        // imprimimos cuenta, precio medio del modelo y precio total
                        $precioMedioModelo = $cuentaVehiculos > 0 ? $totalPrecioModelo / $cuentaVehiculos : 0;
                        echo "<tr>
                                <td colspan = '2'></td>
                                <td colspan = '3' class = 'cuenta'>Cuenta: {$cuentaVehiculos}</td>
                              </tr>
                              <tr>
                                <td colspan = '2'></td>
                                <td colspan = '3' class = 'media-total'>Precio medio modelo: {$precioMedioModelo} € | Precio total modelo: {$totalPrecioModelo} €</td>
                              </tr>";
                    }
                    // imprimimos cuenta, precio medio y precio total del fabricante
                    $precioMedioFabricante = $cuentaVehiculosFabricante > 0 ? $totalPrecioFabricante / $cuentaVehiculosFabricante : 0;
                    echo "<tr>
                            <td></td>
                            <td colspan = '4' class = 'cuenta'>Cuenta: {$cuentaModelos}</td>
                          </tr>
                          <tr>
                            <td></td>
                            <td colspan = '4' class = 'media-total'>Precio medio fabricante: {$precioMedioFabricante} € | Precio total fabricante: {$totalPrecioFabricante} €</td>
                        </tr>";
                }
                //imprimir cuenta, precio total y media de todos los vehículos
                $precioMedioGeneral = $cuentaVehiculosGeneral > 0 ? $totalPrecioGeneral / $cuentaVehiculosGeneral : 0;
                $precioMedioFormateado = number_format($precioMedioGeneral, 2, ',', '.');
                echo "      <tr>
                                <td colspan = '5' class = 'cuenta'>Cuenta: {$cuentaFabricantes}</td>
                            </tr>
                             <tr>
                                <td colspan = '5' class = 'media-total'>Precio medio: {$precioMedioFormateado} € | Precio total: {$totalPrecioGeneral} €</td>
                            </tr>
                        </tbody>
                      </table>";

            }
            catch(PDOException $p_error) {
                echo $p_error;
            }
        ?>
    </body>
</html>