<?php
class Piso extends Inmueble {
    private $planta;
    private $tieneAscensor;

    public function setDatosPiso($titulo, $precio, $direccion, $planta, $tieneAscensor) {
        $this->titulo = $titulo;
        $this->precio = $precio;
        $this->direccion = $direccion;
        $this->planta = $planta;
        $this->tieneAscensor = $tieneAscensor;
    }

    public function guardar() {
        // Aquí irá la lógica PDO para insertar en las tablas 'inmuebles' y 'pisos' [cite: 12]
    }

    public function actualizar() {
        // Lógica para editar el piso 
    }
}