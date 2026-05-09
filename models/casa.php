<?php
class Casa extends Inmueble {
    private $metrosJardin;
    private $tienePiscina;

    public function setDatosCasa($titulo, $precio, $direccion, $metrosJardin, $tienePiscina) {
        $this->titulo = $titulo;
        $this->precio = $precio;
        $this->direccion = $direccion;
        $this->metrosJardin = $metrosJardin;
        $this->tienePiscina = $tienePiscina;
    }

    public function guardar() {
        
    }

    public function actualizar() {
      
    }
}