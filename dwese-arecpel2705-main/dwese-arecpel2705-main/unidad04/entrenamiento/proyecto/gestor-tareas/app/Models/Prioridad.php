<?php
/**
 * Prioridad de una tarea: Baja, Media o Alta.
 */

declare(strict_types=1);

/**
 * Prioridades posibles para una tarea.
 */
enum Prioridad: int
{
    /** Prioridad baja. */
    case Baja = 1;
    /** Prioridad media. */
    case Media = 2;
    /** Prioridad alta. */
    case Alta = 3;

    /**
     * Devuelve el texto a mostrar para la prioridad.
     *
     * @return string Texto legible de la prioridad.
     */
    public function etiqueta(): string
    {
        return match ($this) {
            self::Baja => "Baja",
            self::Media => "Media",
            self::Alta => "Alta",
        };
    }
}
