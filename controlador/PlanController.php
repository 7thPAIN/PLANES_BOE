<?php
// ejercicio5/controlador/PlanController.php

require_once 'modelo/PlanModel.php';

class PlanController {
    
    public function index() {
        $modelo = new PlanModel();
        $planes = $modelo->obtenerPlanes();
        
        if (empty($planes)) {
            header("HTTP/1.0 404 Not Found");
            echo "<h1>No se encontraron planes</h1>";
            echo "<p><a href='index.php'>Volver a intentar</a></p>";
            exit;
        }
        
        require_once 'vista/plan/index.php';
    }
}
?>