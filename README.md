# Caso práctico

Elabore el informe del stock de vehículos de un concesionario a partir de la tabla VEHICULO que consta de los siguientes campos:
INTEGER VARCHAR(15) VARCHAR(15) VARCHAR(15)
ID_VEHICULO (PK) FABRICANTE MODELO COLOR

=============== ========== =========== ============
1 SEAT IBIZA BLANCO
2 SEAT IBIZA AMARILLO
3 SEAT AROSA NEGRO
4 SEAT IBIZA VERDE
5 RENAULT CLIO NEGRO
6 SEAT AROSA AZUL
7 RENAULT TWINGO VERDE
8 RENAULT CLIO CIAN
9 RENAULT CLIO AZUL

Cree la base de datos, a continuación, la tabla vehículo e inserte los registros mediante sentencias INSERT INTO.
Agrupe los datos por fabricante y modelo, ordenando por las columnas fabricante, modelo y color ascendentemente.
Cuente los registros por cada grupo para obtener el número de vehículos de cada modelo, la cantidad de modelos de cada fabricante y el número de
fabricantes.
La información se presentará en forma de tabla destacando en color cada grupo.

![Tabla de vehículos](tabla-vehiculos.jpg)

Realice las modificaciones necesarias para incluir el precio de los vehículos en el informe. Se mostrará por cada modelo y fabricante, el
precio total y la media.