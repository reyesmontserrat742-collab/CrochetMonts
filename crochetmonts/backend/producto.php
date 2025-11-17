<?php
// backend/producto.php

require_once __DIR__ . '/db.php';   // aquí está getPDO()

/**
 * Obtener todos los productos
 */
function obtenerProductos(): array {
    $pdo = getPDO();
    $sql = "SELECT id, nombre, descripcion, precio, imagen, categoria
            FROM productos
            ORDER BY nombre";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

/**
 * Obtener un producto por su ID
 */
function obtenerProductoPorId(int $idProducto): ?array {
    $pdo = getPDO();
    $sql = "SELECT id, nombre, descripcion, precio, imagen, categoria
            FROM productos
            WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $idProducto]);
    $producto = $stmt->fetch();
    return $producto ?: null;
}

/**
 * Registrar una compra de un producto para un usuario
 * OJO: tu tabla compras solo tiene (id_usuario, id_producto, cantidad, fecha)
 * NO insertamos 'total'.
 */
function registrarCompra(int $idUsuario, int $idProducto, int $cantidad): bool {
    $pdo = getPDO();

    $sqlInsert = "INSERT INTO compras (id_usuario, id_producto, cantidad, fecha)
                  VALUES (:id_usuario, :id_producto, :cantidad, NOW())";
    $stmt = $pdo->prepare($sqlInsert);

    return $stmt->execute([
        ':id_usuario'  => $idUsuario,
        ':id_producto' => $idProducto,
        ':cantidad'    => $cantidad
    ]);
}

/**
 * Obtener todas las compras de un usuario
 * Aquí calculamos el total como precio * cantidad (sin guardar en la BD).
 */
function obtenerComprasUsuario(int $idUsuario): array {
    $pdo = getPDO();

    $sql = "SELECT 
                c.id AS id_compra,
                c.fecha,
                c.cantidad,
                p.nombre,
                p.precio,
                (p.precio * c.cantidad) AS total   -- 👈 aquí se calcula el total
            FROM compras c
            JOIN productos p ON p.id = c.id_producto
            WHERE c.id_usuario = :id_usuario
            ORDER BY c.fecha DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_usuario' => $idUsuario]);

    return $stmt->fetchAll();
}

/**
 * Eliminar una compra específica de un usuario
 */
function eliminarCompraUsuario(int $idCompra, int $idUsuario): bool {
    $pdo = getPDO();

    $sql = "DELETE FROM compras
            WHERE id = :id_compra
              AND id_usuario = :id_usuario";

    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':id_compra'  => $idCompra,
        ':id_usuario' => $idUsuario
    ]);
}
