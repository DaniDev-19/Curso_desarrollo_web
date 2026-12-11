<?php
class Router
{
    public static function route(string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH);
        $path = is_string($path) ? trim($path, "/") : "";
        $method = strtoupper($_SERVER["REQUEST_METHOD"] ?? "GET");

        $routes = [
            [
                "pattern" => "#^(?:|products)$#",
                "methods" => ["GET" => ["index", []]],
            ],
            [
                "pattern" => "#^products/create$#",
                "methods" => ["GET" => ["create", []]],
            ],
            [
                "pattern" => "#^products/store$#",
                "methods" => ["POST" => ["store", []]],
            ],
            [
                "pattern" => "#^products/edit/([1-9][0-9]*)$#",
                "methods" => ["GET" => ["edit", [1]]],
            ],
            [
                "pattern" => "#^products/update/([1-9][0-9]*)$#",
                "methods" => ["POST" => ["update", [1]]],
            ],
            [
                "pattern" => "#^products/delete/([1-9][0-9]*)$#",
                "methods" => ["POST" => ["delete", [1]]],
            ],
        ];

        foreach ($routes as $route) {
            if (!preg_match($route["pattern"], $path, $matches)) {
                continue;
            }

            if (!isset($route["methods"][$method])) {
                header("Allow: " . implode(", ", array_keys($route["methods"])));
                http_response_code(405);
                echo "Método no permitido";
                return;
            }

            [$action, $parameterIndexes] = $route["methods"][$method];
            $parameters = array_map(
                static fn(int $index): int => (int) $matches[$index],
                $parameterIndexes,
            );

            require_once __DIR__ . "/../controllers/ProductController.php";
            $controller = new ProductController();
            $controller->{$action}(...$parameters);
            return;
        }

        http_response_code(404);
        echo "Página no encontrada";
    }
}
