# QA: casos de prueba y reporte de bugs
 
## 4.1 Casos de prueba
 
Los casos siguen la especificación de la Parte 3 e incluyen los límites de cada validación. La numeración de los casos empieza en CP-02 

 
| ID | Descripción | Pasos | Datos de entrada | Resultado esperado |
|---|---|---|---|---|
| CP-02 | Crear tarea con el título mínimo | 1. Ir a /tareas/crear 2. Llenar el formulario 3. Guardar | titulo: "abc" (3 caracteres), prioridad: media | Redirige al listado, muestra "Tarea creada correctamente." y la tarea aparece de primera |
| CP-03 | Rechazar título por debajo del mínimo | 1. Ir a /tareas/crear 2. Llenar el formulario 3. Guardar | titulo: "ab" (2 caracteres), prioridad: media | No se crea la tarea y muestra "El título es obligatorio y debe tener entre 3 y 100 caracteres." |
| CP-04 | Rechazar título vacío | 1. Ir a /tareas/crear 2. Dejar el título vacío 3. Guardar | titulo: vacío, prioridad: media | No se crea la tarea y muestra "El título es obligatorio y debe tener entre 3 y 100 caracteres." |
| CP-05 | Crear tarea con el título máximo | 1. Ir a /tareas/crear 2. Llenar el formulario 3. Guardar | titulo: 100 caracteres, prioridad: media | Redirige al listado, muestra "Tarea creada correctamente." y el título se guarda completo |
| CP-06 | Rechazar título por encima del máximo | 1. Ir a /tareas/crear 2. Llenar el formulario 3. Guardar | titulo: 101 caracteres, prioridad: media | No se crea la tarea y muestra "El título es obligatorio y debe tener entre 3 y 100 caracteres." |
| CP-07 | Crear tarea con la descripción máxima | 1. Ir a /tareas/crear 2. Llenar el formulario 3. Guardar | titulo: "Comprar pan", descripcion: 500 caracteres, prioridad: media | Redirige al listado y muestra "Tarea creada correctamente." |
| CP-08 | Rechazar descripción por encima del máximo | 1. Ir a /tareas/crear 2. Llenar el formulario 3. Guardar | titulo: "Comprar pan", descripcion: 501 caracteres, prioridad: media | No se crea la tarea y muestra "La descripción no puede superar los 500 caracteres." |
| CP-09 | Crear tarea sin los campos opcionales | 1. Ir a /tareas/crear 2. Llenar solo título y prioridad 3. Guardar | titulo: "Comprar pan", descripcion: vacía, prioridad: baja, fecha_limite: vacía | Redirige al listado y muestra "Tarea creada correctamente." |
| CP-10 | Rechazar una prioridad que no existe | 1. Ir a /tareas/crear 2. Con las herramientas del navegador, cambiar el value de la opción seleccionada 3. Llenar el título 4. Guardar | titulo: "Comprar pan", prioridad: urgente | No se crea la tarea y muestra "La prioridad debe ser baja, media o alta." |
| CP-11 | Crear tarea con fecha límite de hoy | 1. Ir a /tareas/crear 2. Llenar el formulario 3. Guardar | titulo: "Comprar pan", prioridad: alta, fecha_limite: fecha de hoy | Redirige al listado, muestra "Tarea creada correctamente." y aparece la fecha de hoy |
| CP-12 | Rechazar fecha límite pasada | 1. Ir a /tareas/crear 2. Llenar el formulario 3. Guardar | titulo: "Comprar pan", prioridad: alta, fecha_limite: fecha de ayer | No se crea la tarea y muestra "La fecha límite debe ser hoy o una fecha futura." |
| CP-13 | Editar una tarea | 1. En /tareas, pulsar Editar en una tarea 2. Comprobar que el formulario tiene sus datos 3. Cambiar los datos 4. Guardar | titulo: "Comprar leche", prioridad: alta | Redirige al listado, muestra "Tarea actualizada correctamente." y aparecen los datos nuevos |
| CP-14 | Rechazar una edición inválida | 1. En /tareas, pulsar Editar en una tarea 2. Cambiar el título 3. Guardar | titulo: "ab" | Muestra "El título es obligatorio y debe tener entre 3 y 100 caracteres." y la tarea conserva su título anterior |
| CP-15 | Marcar y desmarcar una tarea | 1. En /tareas, pulsar Marcar en una tarea pendiente 2. Pulsar Desmarcar en la misma tarea | Tarea pendiente existente | Al marcarla muestra ✓ y se ve diferente a las pendientes; al desmarcarla vuelve a pendiente. No aparece ningún mensaje |
| CP-16 | Cancelar la eliminación | 1. En /tareas, pulsar Eliminar en una tarea 2. Cancelar la confirmación | Tarea existente | La tarea sigue en el listado y no aparece ningún mensaje |
| CP-17 | Eliminar una tarea | 1. En /tareas, pulsar Eliminar en una tarea 2. Aceptar la confirmación | Tarea existente | Redirige al listado, muestra "Tarea eliminada." y la tarea ya no aparece |
 
## 4.2 Revisión de código y reporte de bugs
 
El controlador llama a `$this->mensajes()`, pero ese método no aparece en el código entregado. 
 
### Bug 1: marcar una tarea como completada no guarda el cambio
 
- **Severidad:** alta
- **Pasos para reproducir:**
  1. Crear una tarea.
  2. En el listado, pulsar el botón para marcarla como completada.
  3. Revisar el estado de la tarea.
- **Resultado esperado:** la tarea queda completada y se muestra con ✓.
- **Resultado obtenido:** redirige al listado sin ningún error, pero la tarea sigue pendiente.
- **Dónde está el error:** método `toggle`. Cambia el valor de `$tarea->completada` en memoria, pero nunca llama a `save()`.
- **Corrección:** agregar `$tarea->save();` antes del `return`.
 
### Bug 2: la prioridad "urgente" pasa la validación y produce un error 500
 
- **Severidad:** alta
- **Pasos para reproducir:**
  1. Ir a /tareas/crear.
  2. Con las herramientas del navegador, cambiar el value de la prioridad seleccionada a `urgente`.
  3. Escribir un título válido y guardar.
- **Resultado esperado:** no se crea la tarea y se muestra "La prioridad debe ser baja, media o alta."
- **Resultado obtenido:** error 500, porque la columna `prioridad` solo admite baja, media y alta, y la base de datos rechaza el valor.
- **Dónde está el error:** método `store`, línea `'prioridad' => 'required|in:baja,media,alta,urgente'`.
- **Corrección:** `'prioridad' => 'required|in:baja,media,alta'`.
 
### Bug 3: se aceptan títulos de más de 100 caracteres
 
- **Severidad:** alta
- **Pasos para reproducir:**
  1. Ir a /tareas/crear.
  2. Escribir un título de 101 caracteres y elegir una prioridad.
  3. Guardar.
- **Resultado esperado:** no se crea la tarea y se muestra "El título es obligatorio y debe tener entre 3 y 100 caracteres."
- **Resultado obtenido:** la validación lo acepta. En MySQL produce un error 500, porque la columna es de 100 caracteres. En SQLite, que no aplica ese límite, la tarea se guarda con un título inválido.
- **Dónde está el error:** método `store`, línea `'titulo' => 'required|min:3|max:150'`.
- **Corrección:** `'titulo' => 'required|min:3|max:100'`.
 
### Bug 4: no se puede crear una tarea con fecha límite de hoy
 
- **Severidad:** media
- **Pasos para reproducir:**
  1. Ir a /tareas/crear.
  2. Escribir un título válido, elegir una prioridad y poner la fecha de hoy como fecha límite.
  3. Guardar.
- **Resultado esperado:** la tarea se crea y se muestra "Tarea creada correctamente."
- **Resultado obtenido:** no se crea y muestra "La fecha límite debe ser hoy o una fecha futura.", aunque la fecha es la de hoy.
- **Dónde está el error:** método `store`, línea `'fecha_limite' => 'nullable|date|after:today'`. `after` excluye el día de hoy.
- **Corrección:** `'fecha_limite' => 'nullable|date|after_or_equal:today'`.
 
### Otros bugs
 
- **Bug 5 (media), método `index`:** lista las tareas de la más antigua a la más reciente. Corrección: `orderBy('created_at', 'desc')`.
- **Bug 6 (baja), método `destroy`:** muestra "Tarea eliminada correctamente." en lugar del texto exacto. Corrección: `'Tarea eliminada.'`.
- **Bug 7 (alta), métodos faltantes:** no existen `create`, `edit` ni `update`, así que esas tres rutas responden con error 500. Corrección: implementarlos según la especificación.
 
