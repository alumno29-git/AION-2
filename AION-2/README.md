# AION-2 Online 
#### Izan Sánchez y Dámaso González

## Descripción

Este proyecto consiste en una pequeña aplicación web hecha en PHP basada en el videojuego AION-2.

Permite registrar un jugador, elegir una de las razas del juego, elegir un personaje, seleccionar una dificultad y consultar las misiones disponibles con sus respectivas recompensas.

## Archivos del proyecto

- **index.php:** Es la página principal. Contiene el formulario para introducir el nombre del jugador, seleccionar la raza, elegir un personaje, seleccionar la dificultad y escribir un comentario.

- **procesar.php:** Recoge los datos del formulario y comprueba que sean correctos. Después envía la información a la página de resultados.

- **resultados.php:** Muestra los datos del jugador y del personaje seleccionado. También enseña la raza, las misiones según la dificultad elegida, sus recompensas y un resumen del dinero total.

### Carpeta includes

- **config.php:** Contiene la configuración general de la aplicación, como el nombre del juego, la versión y la moneda (Kinah).

- **datos.php:** Guarda los datos de las misiones, los personajes disponibles, las razas y las dificultades.

- **funciones.php:** Contiene las funciones que utiliza la aplicación, como calcular las recompensas, filtrar misiones por dificultad, generar estrellas y encontrar la misión con mayor recompensa.

- **header.php:** Contiene la cabecera de la página, el título y los estilos CSS.

- **footer.php:** Contiene el pie de página con el año y el enlace para volver al inicio.

## Cómo funciona

1. Entramos en la página principal.
2. Rellenamos el formulario con nuestros datos.
3. Los datos se envían a `procesar.php`, donde se realizan las comprobaciones.
4. Si todo está correcto, pasamos a `resultados.php`.
5. Finalmente, aparecen las misiones disponibles y el resumen de recompensas.

## Problemas que nos ha dado

Cuando queríamos enviar los datos se quedaba atascado en /procesar.php con la pantalla en blanco, ya que una de las validaciones estaba mal construida, pero arreglando eso, ya nos funcionaba correctamente.

Al integrar el campo de selección de raza el id y nombre del campo del formulario erán incorrectos debido a la reutilización del código de seleción de clase por lo que al enviar el formulario saltaba el error de validación de la dificltad.

Al agregar una nueva dificultad de misión se aplicaban las estrellas por defecto (1). Solucionado añadiendo una línea "if" a la función generarEstrellas.

### Repositorio
https://github.com/alumno29-git/AION-2/