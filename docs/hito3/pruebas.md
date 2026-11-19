# Casos de prueba - Hito 3

| N.º | Caso de prueba | Pasos | Resultado esperado / obtenido | Estado |
|---|---|---|---|---|
| 1 | Inscribir equipo con nombre vacío (cliente) | Abrir un torneo, dejar el nombre vacío y enviar | Esperado: mensaje "Escribe el nombre del equipo." / Obtenido: [COMPLETA] | [Aprobado o Fallido] |
| 2 | Inscribir equipo válido (cliente) | Escribir "Los Tigres" y delegado "Mario Cruz" y enviar | Esperado: mensaje de éxito y el equipo aparece en la lista / Obtenido: [COMPLETA] | [Aprobado o Fallido] |
| 3 | Inscribir nombre repetido | Inscribir otra vez "Los Tigres" en el mismo torneo | Esperado: error de nombre repetido / Obtenido: [COMPLETA] | [Aprobado o Fallido] |
| 4 | Cliente entra a la zona de admin | Escribir /admin/dashboard con sesión de cliente | Esperado: error 403 / Obtenido: [COMPLETA] | [Aprobado o Fallido] |
| 5 | Generar fixture (admin) | Entrar a un torneo con 4 equipos y pulsar Generar fixture | Esperado: aparecen 6 partidos / Obtenido: [COMPLETA] | [Aprobado o Fallido] |
| 6 | Guardar resultado válido (admin) | Escribir 2 y 1 en un partido y guardar | Esperado: la tabla de posiciones se actualiza (3 puntos al ganador) / Obtenido: [COMPLETA] | [Aprobado o Fallido] |
| 7 | Guardar resultado vacío (admin) | Dejar los goles vacíos y guardar | Esperado: mensaje de error de validación / Obtenido: [COMPLETA] | [Aprobado o Fallido] |
| 8 | Cancelar inscripción (cliente) | En Mis inscripciones pulsar Cancelar inscripción | Esperado: el equipo desaparece de la lista / Obtenido: [COMPLETA] | [Aprobado o Fallido] |

Nota: escribir "Aprobado" solo si el resultado se vio de verdad al probar.
