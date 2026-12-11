<?php
$config = require __DIR__ . '/../config/db.php';

try {
    $pdo = new PDO($config['dsn'], $config['username'], $config['password'], $config['attributes'] ?? []);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "
    CREATE TABLE IF NOT EXISTS proveedor (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre_empresa VARCHAR(255) NOT NULL,
        rfc VARCHAR(20) NOT NULL,
        domicilio VARCHAR(255) NOT NULL,
        telefono VARCHAR(20) NOT NULL,
        correo_electronico VARCHAR(150) NOT NULL,
        actividad_comercial VARCHAR(150) DEFAULT 'General',
        estatus VARCHAR(50) DEFAULT 'Pendiente',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;

    CREATE TABLE IF NOT EXISTS seleccion_proveedor (
        id INT AUTO_INCREMENT PRIMARY KEY,
        proveedor_id INT NOT NULL,
        fecha DATE NOT NULL,
        criterio_1 INT NOT NULL,
        criterio_2 INT NOT NULL,
        criterio_3 INT NOT NULL,
        criterio_4 INT NOT NULL,
        criterio_5 INT NOT NULL,
        criterio_6 INT NOT NULL,
        criterio_7 INT NOT NULL,
        total_puntos INT NOT NULL,
        FOREIGN KEY (proveedor_id) REFERENCES proveedor(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;

    CREATE TABLE IF NOT EXISTS evaluacion_proveedor (
        id INT AUTO_INCREMENT PRIMARY KEY,
        proveedor_id INT NOT NULL,
        fecha DATE NOT NULL,
        criterio_1 INT NOT NULL,
        criterio_2 INT NOT NULL,
        total_puntos INT NOT NULL,
        comentarios TEXT,
        firma_jefe VARCHAR(255),
        FOREIGN KEY (proveedor_id) REFERENCES proveedor(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;

    CREATE TABLE IF NOT EXISTS induccion_tecnm (
        id INT AUTO_INCREMENT PRIMARY KEY,
        proveedor_id INT NOT NULL,
        nombres_personas TEXT NOT NULL,
        evidencia_video VARCHAR(255) NOT NULL,
        evidencia_identificacion VARCHAR(255) NOT NULL,
        fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (proveedor_id) REFERENCES proveedor(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;
    ";

    $pdo->exec($sql);
    echo "<h1 style='color:green; font-family:Arial;'>✅ ¡TABLAS CREADAS EXITOSAMENTE EN AIVEN!</h1>";
    echo "<p style='font-family:Arial;'>Ya puedes entrar a tu sistema: <a href='index.php'>Ir al Catálogo de Proveedores</a></p>";
} catch (Exception $e) {
    echo "<h1 style='color:red;'>Error:</h1><pre>" . $e->getMessage() . "</pre>";
}
