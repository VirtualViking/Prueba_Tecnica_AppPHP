# Respuestas

## A. Conceptos

### 1. ¿Qué es el patrón MVC y qué responsabilidad tiene cada parte?

Es una forma de organizar la aplicación en tres partes para no mezclar responsabilidades. El **modelo** maneja los datos y su acceso a la base de datos, la **vista** muestra la información al usuario y el **controlador** recibe la petición, usa el modelo y decide qué responder.

### 2. Diferencia entre los métodos HTTP GET y POST. ¿Cuándo usarías cada uno?

GET pide información y no debería modificar nada. POST envía datos en el cuerpo de la petición, para crear algo o ejecutar una acción. Usaría GET para ver el listado de tareas y POST para guardar una tarea nueva.

### 3. ¿Qué es Eloquent en Laravel y qué problema resuelve?

Es el ORM de Laravel, cada tabla se representa con una clase y cada registro con un objeto. Asi se evita escribir SQL a mano para las operaciones comunes.

### 4. ¿Qué hace el comando `php artisan migrate` y para qué sirven las migraciones?

Ejecuta las migraciones que todavía no se han aplicado en la base de datos y registra cuáles ya corrieron. Las migraciones describen en código los cambios de estructura, como crear una tabla o una columna.

### 5. Diferencia entre `==` y `===` en PHP. Da un ejemplo donde el resultado cambie.

`==` compara los valores y convierte los tipos si son distintos; `===` pide que coincidan el valor y el tipo. Por ejemplo, `5 == "5"` es `true`, pero `5 === "5"` es `false` porque uno es entero y el otro es texto.

### 6. ¿Qué es Composer y cuál es la diferencia entre `composer install` y `composer update`?

Es el gestor de dependencias de PHP. `composer install` instala las versiones guardadas en `composer.lock`, y `composer update` busca versiones más nuevas permitidas por `composer.json`.

### 7. En Git, ¿cuál es la diferencia entre `git pull` y `git fetch`?

`git fetch` descarga los cambios del remoto, y no afecta mi rama local. `git pull` hace ese fetch y además integra los cambios en mi rama actual.

## B. Situaciones

### 8. Un usuario reporta: "Creo una tarea, le doy guardar y no pasa nada". ¿Qué pasos sigues para encontrar la causa?

Primero intento reproducirlo con los mismos datos y el mismo navegador del usuario. Luego miro en las herramientas del navegador si hay errores en la consola y si la petición POST sale y con qué código responde. Si no sale, el problema está en el formulario;

### 9. Tu código funciona en tu computador, pero en el servidor muestra "Error 500". ¿Qué revisas primero y por qué?

Primero el log (`storage/logs/laravel.log` o el del servidor), porque el 500 es genérico y ahí está el error real. Como en local funciona, después comparo lo que cambia entre entornos: variables del `.env` y `APP_KEY`, conexión a la base de datos, migraciones, versión y extensiones de PHP.

### 10. Revisando el código de un compañero ves la contraseña de la base de datos escrita directamente en un archivo que va al repositorio. ¿Qué haces y cómo debería manejarse?

Le diría por privado y pido el cambio antes de aprobar el código. Si ya se subió, hay que cambiar la contraseña, porque borrarla del archivo no la elimina del historial de Git. Debe ir en el `.env`, excluido con `.gitignore`; al repositorio solo va un `.env.example` sin valores reales.

### 11. Una consulta que antes respondía rápido ahora tarda varios segundos porque la tabla creció a cientos de miles de registros. ¿Qué revisarías?

Empezaría con `EXPLAIN` para ver si está recorriendo toda la tabla y si faltan índices en las columnas del `WHERE`, `JOIN` u `ORDER BY`. 

### 12. Te asignan una tarea cuyo requisito es ambiguo, tu líder no responde hasta mañana y la entrega es hoy. ¿Qué haces?

Busco aclararlo con la documentación del proyecto, tareas parecidas o un compañero que conozca el tema. Si no funciona, tomo una decision más razonable y fácil de cambiar, y entrego a tiempo. Le dejo escrito a mi líder qué asumí, por qué y qué alternativa había.

### 13. Explica la diferencia entre una prueba unitaria, una de integración y una end-to-end. Da un ejemplo de cada una usando la app de tareas de la Parte 3.

- **Unitaria:** prueba una pieza aislada. Ejemplo: que el modelo `Tarea` convierta `completada` de `1` a `true`, sin usar la base de datos.
- **Integración:** prueba varias piezas juntas. Ejemplo: enviar un POST a `/tareas` y comprobar que pasa la validación, se guarda en la base de datos y redirige al listado.
- **End-to-end:** prueba el flujo completo como un usuario. Ejemplo: abrir el navegador, llenar el formulario, guardar y ver la tarea en la lista.

### 14. Encontraste un bug. ¿Qué información debe tener un buen reporte para que un desarrollador lo pueda corregir sin preguntarte nada?

Un título claro del bug, los pasos exactos para reproducirlo con los datos usados, el resultado esperado y el obtenido. 
