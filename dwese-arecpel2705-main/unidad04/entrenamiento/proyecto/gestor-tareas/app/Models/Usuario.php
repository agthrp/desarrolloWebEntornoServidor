<?php
/**
 * Persona del equipo que usa el gestor y a la que se asignan tareas.
 *
 * No cambia una vez creado: sus propiedades son públicas y de solo lectura.
 */

declare(strict_types=1);

class Usuario
{
    /**
     * @param int    $id     Identificador del usuario.
     * @param string $login  Nombre con el que inicia sesión (ana, luis…).
     * @param string $nombre Nombre completo.
     */
    public function __construct(
        public readonly int $id,
        public readonly string $login,
        public readonly string $nombre,
    ) {
    }
}
