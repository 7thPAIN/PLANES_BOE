<?php
// ejercicio5/modelo/PlanModel.php

class PlanModel {
    
    public function obtenerPlanes() {
        $url = "https://www.boe.es/rss/canal.php?c=planes";
        
        $feed = @simplexml_load_file($url);
        
        if (!$feed) {
            header("HTTP/1.0 503 Service Unavailable");
            echo "<h1>Error 503 - Servicio no disponible</h1>";
            echo "<p>No se pudo conectar con el BOE. Inténtelo más tarde.</p>";
            echo "<p><a href='index.php'>Volver a intentar</a></p>";
            exit;
        }
        
        if (!isset($feed->channel->item)) {
            header("HTTP/1.0 204 No Content");
            echo "<h1>No hay datos disponibles</h1>";
            echo "<p>El feed no contiene planes en este momento.</p>";
            echo "<p><a href='index.php'>Volver a intentar</a></p>";
            exit;
        }
        
        $planes = [];
        $items = $feed->channel->item;
        $contador = 0;
        
        foreach ($items as $item) {
            $planes[] = [
                'titulo' => (string)$item->title,
                'descripcion' => (string)$item->description,
                'enlace' => (string)$item->link
            ];
            
            $contador++;
            if ($contador >= 10) break;
        }
        
        return $planes;
    }
}
?>