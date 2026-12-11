<?php
abstract class Controller
{
    protected function view(string $view, array $data = []): void
    {
        $data["csrfToken"] = $this->csrfToken();
        extract($data, EXTR_SKIP);
        ob_start();
        require __DIR__ . "/../views/$view.php";
        $content = ob_get_clean();
        require __DIR__ . "/../views/layout.php";
    }

    protected function escape(string|int|float|null $value): string
    {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES | ENT_SUBSTITUTE,
            "UTF-8",
        );
    }

    protected function requireValidCsrfToken(): void
    {
        $token = $_POST["_csrf_token"] ?? null;
        if (
            !is_string($token) ||
            !isset($_SESSION["csrf_token"]) ||
            !hash_equals($_SESSION["csrf_token"], $token)
        ) {
            http_response_code(403);
            echo "La solicitud no pudo validarse. Recarga la página e inténtalo de nuevo.";
            exit;
        }
    }

    private function csrfToken(): string
    {
        if (!isset($_SESSION["csrf_token"])) {
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
        }

        return $_SESSION["csrf_token"];
    }
}
