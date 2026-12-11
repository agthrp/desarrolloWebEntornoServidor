<?php
/**
 * Controlador de las tareas: recibe cada petición, pide los datos al modelo y elige la vista.
 */

declare(strict_types=1);

class TareaController extends Controller
{
    /**
     * Lista de tareas, ordenadas por estado.
     */
    public function index(): void
    {
        $tareas = Tarea::all();

        // Primero las que están sin comenzar; las del mismo estado conservan su orden
        usort($tareas, fn(Tarea $a, Tarea $b): int => $a->getEstado()->id <=> $b->getEstado()->id);

        $pendientes = count(array_filter($tareas, fn(Tarea $tarea): bool => !$tarea->estaFinalizada()));

        view("tareas.index", ["tareas" => $tareas, "pendientes" => $pendientes]);
    }

    /**
     * Ficha de una tarea, cuyo identificador llega en ?id=.
     */
    public function show(): void
    {
        $id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
        if ($id === false) {
            view("errors.404", ["mensaje" => "El identificador de la tarea no es válido."]);
            return;
        }

        try {
            $tarea = Tarea::findOrFail($id);
        } catch (TareaNoEncontradaException $ex) {
            view("errors.404", ["mensaje" => $ex->getMessage()]);
            return;
        }

        view("tareas.show", ["tarea" => $tarea]);
    }
}
