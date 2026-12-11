<?php
/**
 * Estado en el que se encuentra una tarea: Sin comenzar, En desarrollo, En pruebas…
 *
 * No cambia una vez creado: sus propiedades son públicas y de solo lectura.
 */

declare(strict_types=1);

class Estado
{
    /** Identificador del estado Finalizada. */
    public const FINALIZADA = 5;

    /**
     * @param int    $id     Identificador del estado.
     * @param string $nombre Nombre que se muestra al usuario.
     */
    public function __construct(
        public readonly int $id,
        public readonly string $nombre,
    ) {
    }
}
