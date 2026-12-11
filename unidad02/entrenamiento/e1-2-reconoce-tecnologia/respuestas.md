# Ejercicio 1.2. Reconoce la tecnología

| Fragmento | Tecnología      | Lenguaje | Delimitador de código | Delimitador para escribir un valor | ¿Escapa automáticamente? |
|---        |---              |---       |---                    |---                                 |---                       |
| A         |     ERB         |Ruby      |<% … %>                |<%= valor %>                        |solo en Rails             |
| B         |    PHP          |PHP       |<?php … ?>             |<?= $valor ?>                       |no                        |
| C         |ASP.NET Web Forms|C#        |<% … %>                |<%= valor %>                        |no                        |
| D         | Servlet         |Java      |— (todo es código)     |out.print(valor)                    |no                        |
| E         |JSP              |Java      |<% … %>                |<%= valor %>                        |no                        |

## Preguntas

1. ¿Qué dos fragmentos usan exactamente los mismos delimitadores? ¿Cómo los distinguirías si te los encontraras en un proyecto?
    A y E, que en E se declara int plazas y en el A no
2. ¿Cuál de los cinco no es código embebido? ¿Qué relación tiene con otro de los fragmentos?
    La D. Con la E porque Tomcat traduce cada página JSP a un servlet antes de ejecutarla.
