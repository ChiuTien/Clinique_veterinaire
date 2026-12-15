<?php

namespace app\api;

class Reponse
{
    public static function succes($data = null, string $message = 'Succès', int $status = 200): void
    {
        \Flight::json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    public static function erreur(string $message, int $status = 400, array $details = []): void
    {
        \Flight::json([
            'success' => false,
            'message' => $message,
            'errors' => $details,
        ], $status);
    }
}
?>