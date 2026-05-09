<?php

class Inmueble {

   
    public static function listar() {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT i.*, p.planta, p.tiene_ascensor, c.metros_jardin, c.tiene_piscina 
                FROM inmuebles i
                LEFT JOIN pisos p ON i.id = p.inmueble_id
                LEFT JOIN casas c ON i.id = c.inmueble_id
                ORDER BY i.id DESC";
        return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public static function obtenerPorId($id) {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT i.*, p.planta, p.tiene_ascensor, c.metros_jardin, c.tiene_piscina 
                FROM inmuebles i
                LEFT JOIN pisos p ON i.id = p.inmueble_id
                LEFT JOIN casas c ON i.id = c.inmueble_id
                WHERE i.id = :id";
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

   
    public static function guardar($datos) {
        $db = Database::getInstance()->getConnection();
        try {
            $db->beginTransaction();

            $sql = "INSERT INTO inmuebles (titulo, precio, direccion, metros_cuadrados, tipo_inmueble) 
                    VALUES (:t, :p, :d, :m, :tipo)";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':t'    => $datos['titulo'],
                ':p'    => $datos['precio'],
                ':d'    => $datos['direccion'],
                ':m'    => $datos['metros_cuadrados'],
                ':tipo' => $datos['tipo']
            ]);

            $id = $db->lastInsertId();

            if ($datos['tipo'] === 'piso') {
                $sqlPiso = "INSERT INTO pisos (inmueble_id, planta, tiene_ascensor) VALUES (:id, :planta, :asc)";
                $db->prepare($sqlPiso)->execute([
                    ':id'     => $id,
                    ':planta' => $datos['planta'],
                    ':asc'    => $datos['ascensor']
                ]);
            } else if ($datos['tipo'] === 'casa') {
                $sqlCasa = "INSERT INTO casas (inmueble_id, metros_jardin, tiene_piscina) VALUES (:id, :jar, :pis)";
                $db->prepare($sqlCasa)->execute([
                    ':id'  => $id,
                    ':jar' => $datos['jardin'],
                    ':pis' => $datos['piscina']
                ]);
            }

            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollBack();
            return false;
        }
    }

   
    public static function borrar($id) {
        $db = Database::getInstance()->getConnection();
        $db->prepare("DELETE FROM pisos WHERE inmueble_id = :id")->execute([':id' => $id]);
        $db->prepare("DELETE FROM casas WHERE inmueble_id = :id")->execute([':id' => $id]);
        return $db->prepare("DELETE FROM inmuebles WHERE id = :id")->execute([':id' => $id]);
    }
}