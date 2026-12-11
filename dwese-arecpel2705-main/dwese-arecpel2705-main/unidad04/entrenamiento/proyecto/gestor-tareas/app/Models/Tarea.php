<?php
/**
 * Tarea del gestor: qué hay que hacer, en qué estado está y a quién está asignada.
 *
 * Sus datos pueden cambiar, así que son privados y se modifican con métodos que validan.
 */

declare(strict_types=1);

require_once __DIR__ . "/Estado.php";
require_once __DIR__ . "/Usuario.php";
require_once __DIR__ . "/Prioridad.php";
require_once __DIR__ . "/TareaNoEncontradaException.php";

class Tarea
{
    /** Número máximo de caracteres del nombre de una tarea. */
    public const LONGITUD_MAXIMA = 100;

    private string $nombre;

    /**
     * @param int                $id           Identificador de la tarea.
     * @param string             $nombre       Qué hay que hacer.
     * @param Estado             $estado       Estado en el que se encuentra.
     * @param Usuario            $usuario      Persona a la que está asignada.
     * @param Prioridad          $prioridad    Prioridad de la tarea.
     * @param DateTimeImmutable|null $fechaLimite Fecha límite de la tarea, o null si no tiene.
     * @throws InvalidArgumentException Si el nombre no es válido.
     */
    public function __construct(
        private int $id,
        string $nombre,
        private Estado $estado,
        private Usuario $usuario,
        private Prioridad $prioridad = Prioridad::Media,
        private ?DateTimeImmutable $fechaLimite = null,
    ) {
        // El nombre pasa por setNombre() para que se valide también al crear la tarea
        $this->setNombre($nombre);
    }

    /**
     * @return int Identificador de la tarea.
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @return string Qué hay que hacer.
     */
    public function getNombre(): string
    {
        return $this->nombre;
    }

    /**
     * Cambia el nombre de la tarea.
     *
     * @param string $nombre Nombre nuevo; se le quitan los espacios del principio y del final.
     * @throws InvalidArgumentException Si queda vacío o supera LONGITUD_MAXIMA caracteres.
     */
    public function setNombre(string $nombre): void
    {
        $nombre = trim($nombre);
        if ($nombre === "") {
            throw new InvalidArgumentException("El nombre de la tarea no puede estar vacío.");
        }
        if (mb_strlen($nombre) > self::LONGITUD_MAXIMA) {
            throw new InvalidArgumentException(
                "El nombre de la tarea no puede tener más de " . self::LONGITUD_MAXIMA . " caracteres."
            );
        }
        $this->nombre = $nombre;
    }

    /**
     * @return Estado Estado en el que se encuentra la tarea.
     */
    public function getEstado(): Estado
    {
        return $this->estado;
    }

    /**
     * @param Estado $estado Estado nuevo de la tarea.
     */
    public function setEstado(Estado $estado): void
    {
        $this->estado = $estado;
    }

    /**
     * @return Usuario Persona a la que está asignada la tarea.
     */
    public function getUsuario(): Usuario
    {
        return $this->usuario;
    }

    /**
     * @return Prioridad Prioridad de la tarea.
     */
    public function getPrioridad(): Prioridad
    {
        return $this->prioridad;
    }

    /**
     * @return DateTimeImmutable|null Fecha límite de la tarea, o null si no tiene.
     */
    public function getFechaLimite(): ?DateTimeImmutable
    {
        return $this->fechaLimite;
    }

    /**
     * Indica si la tarea está vencida.
     *
     * @param DateTimeImmutable|null $hoy Fecha de referencia (por defecto, hoy).
     * @return bool true si tiene fecha límite, la fecha es anterior a hoy y no está finalizada.
     */
    public function estaVencida(?DateTimeImmutable $hoy = null): bool
    {
        if ($this->fechaLimite === null) {
            return false;
        }
        if ($this->estaFinalizada()) {
            return false;
        }
        if ($hoy === null) {
            $hoy = new DateTimeImmutable("today");
        }
        return $this->fechaLimite < $hoy;
    }

    /**
     * @return bool true si la tarea está en el estado Finalizada.
     */
    public function estaFinalizada(): bool
    {
        return $this->estado->id === Estado::FINALIZADA;
    }

    /**
     * Obtiene todas las tareas.
     *
     * Hasta el apartado 6 se crean aquí, en el código; después vendrán de la base de datos.
     *
     * @return Tarea[] Las tareas, ordenadas por identificador.
     */
    public static function all(): array
    {
        $sinComenzar = new Estado(1, "Sin comenzar");
        $enDesarrollo = new Estado(2, "En desarrollo");
        $enPruebas = new Estado(3, "En pruebas");
        $enValidacion = new Estado(4, "En validación");
        $finalizada = new Estado(Estado::FINALIZADA, "Finalizada");

        $ana = new Usuario(1, "ana", "Ana Morales");
        $luis = new Usuario(2, "luis", "Luis Ortega");
        $marta = new Usuario(3, "marta", "Marta Rivas");

        return [
            new Tarea(1, "Diseñar el modelo de datos de la aplicación de reservas", $finalizada, $ana, Prioridad::Alta, new DateTimeImmutable("2026-12-01")),
            new Tarea(2, "Maquetar la página de inicio de la tienda en línea", $enValidacion, $marta, Prioridad::Media, new DateTimeImmutable("2026-12-10")),
            new Tarea(3, "Corregir el error del formulario de contacto", $enPruebas, $luis, Prioridad::Alta, new DateTimeImmutable("2026-12-08")),
            new Tarea(4, "Programar el alta de clientes", $enDesarrollo, $luis, Prioridad::Media, new DateTimeImmutable("2026-12-15")),
            new Tarea(5, "Escribir las pruebas del módulo de facturas", $enDesarrollo, $marta, Prioridad::Baja),
            new Tarea(6, "Configurar las copias de seguridad del servidor", $sinComenzar, $ana, Prioridad::Alta, new DateTimeImmutable("2026-12-05")),
            new Tarea(7, "Preparar la demostración para el cliente", $sinComenzar, $ana, Prioridad::Media, new DateTimeImmutable("2026-12-12")),
            new Tarea(8, "Actualizar la documentación de la API", $sinComenzar, $marta, Prioridad::Baja, new DateTimeImmutable("2026-12-20")),
        ];
    }

    /**
     * Busca una tarea por su identificador.
     *
     * @param int $id Identificador de la tarea.
     * @return ?Tarea La tarea, o null si no existe.
     */
    public static function find(int $id): ?Tarea
    {
        foreach (self::all() as $tarea) {
            if ($tarea->getId() === $id) {
                return $tarea;
            }
        }
        return null;
    }

    /**
     * Busca una tarea por su identificador y lanza una excepción si no existe.
     *
     * @param int $id Identificador de la tarea.
     * @return Tarea La tarea con ese identificador.
     * @throws TareaNoEncontradaException Si no hay ninguna tarea con ese identificador.
     */
    public static function findOrFail(int $id): Tarea
    {
        $tarea = self::find($id);
        if ($tarea === null) {
            throw new TareaNoEncontradaException($id);
        }
        return $tarea;
    }
}
