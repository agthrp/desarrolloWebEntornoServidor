<?php
/**
 * Se lanza cuando no se encuentra una tarea por su identificador.
 */

declare(strict_types=1);

class TareaNoEncontradaException extends Exception
{
    /**
     * @param int $id Identificador de la tarea que no se ha encontrado.
     */
    public function __construct(int $id)
    {
        parent::__construct("No se ha encontrado la tarea con el identificador {$id}.");
    }
}
