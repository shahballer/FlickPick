<?php

session_start();

require_once __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
    exit;
}

if (!isset($_SESSION['user_id']) || !is_numeric($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'You must be logged in to update your watchlist.'
    ]);
    exit;
}

$user_id = (int) $_SESSION['user_id'];//user from session
$tmdb_id = filter_input(INPUT_POST, 'tmdb_id', FILTER_VALIDATE_INT);

if (!$tmdb_id || $tmdb_id <= 0) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid movie ID.'
    ]);
    exit;
}

try {
    $stmt = $conn->prepare(
        'DELETE FROM watchlist
         WHERE user_id = ? AND tmdb_id = ?'
    );
    $stmt->bind_param('ii', $user_id, $tmdb_id);
    $stmt->execute();
    $removed = $stmt->affected_rows > 0;
    $stmt->close();

    if (!$removed) { //error but not fatal
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Movie was not found in your watchlist.'
        ]);
        exit;
    }

    echo json_encode([
        'success' => true,
        'message' => 'Movie removed from your watchlist.'
    ]);
} catch (mysqli_sql_exception $e) {// --------------------------------------------------- fail (fatal)
    error_log('Watchlist removal error: ' . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Unable to remove movie.'
    ]);
}

$conn->close();
