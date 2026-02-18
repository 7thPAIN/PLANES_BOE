<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Planes BOE</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #4CAF50; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #ddd; }
        tr:hover { background: #f9f9f9; }
        .enlace { background: #4CAF50; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; }
        .enlace:hover { background: #45a049; }
        h1 { color: #333; border-bottom: 2px solid #4CAF50; padding-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Planes del BOE</h1>
        <table>
            <tr>
                <th>Título</th>
                <th>Descripción</th>
                <th>Enlace</th>
            </tr>
            <?php foreach ($planes as $plan): ?>
            <tr>
                <td><?php echo htmlspecialchars($plan['titulo']); ?></td>
                <td><?php echo htmlspecialchars($plan['descripcion']); ?></td>
                <td><a href="<?php echo htmlspecialchars($plan['enlace']); ?>" class="enlace" target="_blank">Acceso</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p style="text-align: center; margin-top: 20px;">
            <a href="index.php">← Actualizar</a>
        </p>
    </div>
</body>
</html>