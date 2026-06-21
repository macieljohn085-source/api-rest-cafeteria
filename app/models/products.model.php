<?php

class ProductsModel {

    private $db;

    public function __construct() {
        $this->db = new PDO(
            'mysql:host=localhost;dbname=cafeteriatpp;charset=utf8',
            'root',
            ''
        );
    }

    public function getAll($sort = 'id_producto', $order = 'ASC') {

        $allowedFields = ['id_producto', 'nombre', 'precio'];

        if (!in_array($sort, $allowedFields)) {
            $sort = 'id_producto';
        }

        $order = strtoupper($order);

        if ($order != 'ASC' && $order != 'DESC') {
            $order = 'ASC';
        }

        $query = $this->db->prepare("
            SELECT *
            FROM productos_menu
            ORDER BY $sort $order
        ");

        $query->execute();

        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    public function get($id) {

        $query = $this->db->prepare("
            SELECT *
            FROM productos_menu
            WHERE id_producto = ?
        ");

        $query->execute([$id]);

        return $query->fetch(PDO::FETCH_OBJ);
    }

    public function getByType($id_tipo) {

        $query = $this->db->prepare("
            SELECT *
            FROM productos_menu
            WHERE id_tipo = ?
        ");

        $query->execute([$id_tipo]);

        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    public function insert($nombre, $descripcion, $precio, $id_tipo) {

        $query = $this->db->prepare("
            INSERT INTO productos_menu
            (nombre, descripcion, precio, id_tipo)
            VALUES (?, ?, ?, ?)
        ");

        $query->execute([
            $nombre,
            $descripcion,
            $precio,
            $id_tipo
        ]);

        return $this->db->lastInsertId();
    }

    public function update($id, $nombre, $descripcion, $precio, $id_tipo) {

        $query = $this->db->prepare("
            UPDATE productos_menu
            SET nombre = ?,
                descripcion = ?,
                precio = ?,
                id_tipo = ?
            WHERE id_producto = ?
        ");

        $query->execute([
            $nombre,
            $descripcion,
            $precio,
            $id_tipo,
            $id
        ]);
    }

    public function getAllPaginated($sort, $order, $limit, $offset) {

     $allowedFields = ['id_producto', 'nombre', 'precio'];

    if (!in_array($sort, $allowedFields)) {
        $sort = 'id_producto';
    }

    $order = strtoupper($order);

    if ($order != 'ASC' && $order != 'DESC') {
        $order = 'ASC';
    }

    $query = $this->db->prepare("
        SELECT *
        FROM productos_menu
        ORDER BY $sort $order
        LIMIT ? OFFSET ?
    ");

    $query->bindValue(1, $limit, PDO::PARAM_INT);
    $query->bindValue(2, $offset, PDO::PARAM_INT);

    $query->execute();

    return $query->fetchAll(PDO::FETCH_OBJ);
   }
}