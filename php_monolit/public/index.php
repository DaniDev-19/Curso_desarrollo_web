<?php

ini_set("display_errors", "0");
ini_set("display_startup_errors", "0");
error_reporting(E_ALL);

if (PHP_SAPI === "cli-server") {
    $requestedPath = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH);
    $requestedFile = is_string($requestedPath)
        ? realpath(__DIR__ . $requestedPath)
        : false;

    if (
        $requestedFile !== false &&
        str_starts_with($requestedFile, __DIR__ . DIRECTORY_SEPARATOR) &&
        is_file($requestedFile)
    ) {
        return false;
    }
}

require_once __DIR__ . "/../core/Router.php";

header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("Referrer-Policy: strict-origin-when-cross-origin");
header(
    "Content-Security-Policy: default-src 'self'; style-src 'self'; script-src 'self'; form-action 'self'; base-uri 'self'; frame-ancestors 'none'",
);

session_set_cookie_params([
    "httponly" => true,
    "secure" => isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
    "samesite" => "Lax",
]);
session_start();

Router::route($_SERVER["REQUEST_URI"] ?? "/");
