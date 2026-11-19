# Casos de prueba - Hito 3

| N.º | Caso de prueba | Pasos | Resultado esperado / obtenido | Estado |
|---|---|---|---|---|
| 1 | Inscribir equipo con nombre vacío (cliente) | Abrir un torneo, dejar el nombre vacío y enviar | Esperado: mensaje de error de validación / Obtenido: se mostró el mensaje de error en rojo | Aprobado |
| 2 | Inscribir equipo válido (cliente) | Escribir "Los Tigres" y delegado "Mario Cruz" y enviar | Esperado: mensaje de éxito y el equipo en la lista / Obtenido: mensaje verde y el equipo apareció en la lista | Aprobado |
| 3 | Inscribir nombre repetido | Inscribir otra vez "Los Tigres" en el mismo torneo | Esperado: error de nombre repetido / Obtenido: se mostró el error de que el equipo ya existe | Aprobado |
| 4 | Cliente entra a la zona de admin | Escribir /admin/dashboard con sesión de cliente | Esperado: error 403 / Obtenido: pantalla 403 Acceso denegado | Aprobado |
| 5 | Generar fixture (admin) | Entrar a un torneo con 4 equipos y pulsar Generar fixture | Esperado: se crean los partidos todos contra todos / Obtenido: se generaron los partidos del torneo | Aprobado |
| 6 | Guardar resultado válido (admin) | Escribir 2 y 1 en un partido y guardar | Esperado: el partido queda Finalizado con ese marcador / Obtenido: en la base de datos el partido 1 quedó Finalizado 2 a 1 | Aprobado |
| 7 | Guardar resultado vacío (admin) | Dejar los goles vacíos y guardar | Esperado: mensaje de error de validación / Obtenido: se mostraron los mensajes en rojo "Escribe los goles del equipo local." y "Escribe los goles del equipo visitante." | Aprobado |
| 8 | Cancelar inscripción (cliente) | En Mis inscripciones pulsar Cancelar inscripción | Esperado: el equipo desaparece de la lista / Obtenido: el equipo desapareció de Mis inscripciones | Aprobado |