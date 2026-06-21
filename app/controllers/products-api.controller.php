<?php

require_once './app/models/products.model.php';

class ProductsApiController {

    private $model;

    public function __construct() {
        $this->model = new ProductsModel();
    }

    /**
     * GET /productos
     * GET /productos?sort=precio&order=desc
     * GET /productos?id_tipo=1
     */
   public function getProducts($req, $res) {

    $id_tipo = $req->query->id_tipo ?? null;

    $sort = $req->query->sort ?? 'id_producto';
    $order = $req->query->order ?? 'ASC';

    $page = $req->query->page ?? null;
    $limit = $req->query->limit ?? null;

    if ($id_tipo) {
        $productos = $this->model->getByType($id_tipo);
        return $res->json($productos, 200);
    }

    if ($page && $limit) {

        $offset = ($page - 1) * $limit;

        $productos = $this->model->getAllPaginated(
            $sort,
            $order,
            $limit,
            $offset
        );

        return $res->json($productos, 200);
    }

    $productos = $this->model->getAll($sort, $order);

    return $res->json($productos, 200);
}

    /**
     * GET /productos/:id
     */
    public function getProductById($req, $res) {

        $id = $req->params->id;

        $producto = $this->model->get($id);

        if (!$producto) {
            return $res->json(
                "El producto con id=$id no existe",
                404
            );
        }

        return $res->json($producto, 200);
    }

    /**
     * POST /productos
     */
    public function insertProduct($req, $res) {

        $nombre = $req->body->nombre ?? null;
        $descripcion = $req->body->descripcion ?? null;
        $precio = $req->body->precio ?? null;
        $id_tipo = $req->body->id_tipo ?? null;

        if (
            empty($nombre) ||
            empty($descripcion) ||
            empty($precio) ||
            empty($id_tipo)
        ) {
            return $res->json(
                "Falta completar datos",
                400
            );
        }

        $id = $this->model->insert(
            $nombre,
            $descripcion,
            $precio,
            $id_tipo
        );

        $producto = $this->model->get($id);

        return $res->json($producto, 201);
    }

    /**
     * PUT /productos/:id
     */
    public function updateProduct($req, $res) {

        $id = $req->params->id;

        $producto = $this->model->get($id);

        if (!$producto) {
            return $res->json(
                "El producto con id=$id no existe",
                404
            );
        }

        $nombre = $req->body->nombre ?? null;
        $descripcion = $req->body->descripcion ?? null;
        $precio = $req->body->precio ?? null;
        $id_tipo = $req->body->id_tipo ?? null;

        if (
            empty($nombre) ||
            empty($descripcion) ||
            empty($precio) ||
            empty($id_tipo)
        ) {
            return $res->json(
                "Falta completar datos",
                400
            );
        }

        $this->model->update(
            $id,
            $nombre,
            $descripcion,
            $precio,
            $id_tipo
        );

        $producto = $this->model->get($id);

        return $res->json($producto, 200);
    }
}