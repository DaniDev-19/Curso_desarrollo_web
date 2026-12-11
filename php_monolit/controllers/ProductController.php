<?php
require_once __DIR__ . "/../core/Controller.php";
require_once __DIR__ . "/../models/Product.php";

class ProductController extends Controller
{
    private Product $product;

    public function __construct()
    {
        $this->product = new Product();
    }

    public function index(): void
    {
        $products = $this->product->all();
        $this->view("producto/index", ["products" => $products]);
    }

    public function create(): void
    {
        $this->view("producto/create", ["old" => []]);
    }

    public function store(): void
    {
        $this->requireValidCsrfToken();
        $data = $this->formData();

        if ($this->isValidProductData($data)) {
            $this->product->create($data);
            $this->redirectToProducts();
        }

        http_response_code(422);
        $this->view("producto/create", [
            "error" => "Revisa los datos: completa los campos y usa un precio mayor que cero con hasta dos decimales.",
            "old" => $data,
        ]);
    }

    public function edit(int $id): void
    {
        $product = $this->product->find($id);
        if (!$product) {
            $this->notFound();
        }
        $this->view("producto/edit", ["product" => $product, "old" => []]);
    }

    public function update(int $id): void
    {
        $this->requireValidCsrfToken();
        $product = $this->product->find($id);
        if (!$product) {
            $this->notFound();
        }

        $data = $this->formData();
        if ($this->isValidProductData($data)) {
            $this->product->update($id, $data);
            $this->redirectToProducts();
        }

        http_response_code(422);
        $this->view("producto/edit", [
            "product" => $product,
            "error" => "Revisa los datos: completa los campos y usa un precio mayor que cero con hasta dos decimales.",
            "old" => $data,
        ]);
    }

    public function delete(int $id): void
    {
        $this->requireValidCsrfToken();
        $this->product->delete($id);
        $this->redirectToProducts();
    }

    private function formData(): array
    {
        $fields = ["nombre", "precio", "categoria"];
        $data = [];
        foreach ($fields as $field) {
            $value = $_POST[$field] ?? "";
            $data[$field] = is_string($value) ? trim($value) : "";
        }

        return $data;
    }

    private function isValidProductData(array $data): bool
    {
        return preg_match('/\A[^\r\n]{1,250}\z/u', $data["nombre"]) === 1 &&
            preg_match('/\A[^\r\n]{1,250}\z/u', $data["categoria"]) === 1 &&
            preg_match('/\A\d{1,8}(?:\.\d{1,2})?\z/', $data["precio"]) ===
                1 &&
            (float) $data["precio"] > 0;
    }

    private function redirectToProducts(): never
    {
        header("Location: /products", true, 303);
        exit();
    }

    private function notFound(): never
    {
        http_response_code(404);
        echo "Producto no encontrado";
        exit();
    }
}
