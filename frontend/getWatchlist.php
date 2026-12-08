<?php

session_start();

// This endpoint returns JSON for the watchlist page rather than an HTML page.
header('Content-Type: application/json; charset=utf-8');

// The watchlist page reads data, so reject methods that could change server state.
// security ish
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'movies' => [],
        'message' => 'Invalid request method.'
    ]);
    exit;
}

// Use the session to determine the owner; never accept a user ID from the request.
if (!isset($_SESSION['user_id']) || !is_numeric($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'movies' => [],
        'message' => 'You must be logged in to view your watchlist.'
    ]);
    exit;
}

// db connection
require_once dirname(__DIR__) . '/db.php';

$user_id = (int) $_SESSION['user_id'];

try {
    // The database stores TMDB IDs, ordered newest-first for the watchlist display.
    $stmt = $conn->prepare(
        'SELECT tmdb_id
         FROM watchlist
         WHERE user_id = ?
         ORDER BY saved_at DESC, watchlist_id DESC'
    );
    $stmt->bind_param('i', $user_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $tmdbIds = [];

    // apparently api people dont like when you call the api for nothing so we only call it if we have ids
    while ($row = $result->fetch_assoc()) {
        $tmdbIds[] = (int) $row['tmdb_id'];
    }

    $stmt->close();

    $movies = [];

    // The watchlist stores IDs, so retrieve the disply details from TMDB
    // This should probably happen in the callAPI file but we're almost there and im operating on "if it aint broke dont fix it"
    if ($tmdbIds !== []) {
        $configPath = dirname(__DIR__, 3) . '/config/tmdb.php';
        if (!is_file($configPath) || !is_readable($configPath)) {
            throw new RuntimeException('TMDB configuration file is unavailable.');
        }

        // Keep the bearer token on the server; it is never included in the response.
        $tmdbConfig = require $configPath;
        $tmdbToken = is_array($tmdbConfig) && isset($tmdbConfig['token'])
            ? trim($tmdbConfig['token'])
            : '';

        if ($tmdbToken === '') {
            throw new RuntimeException('TMDB bearer token is not configured.');
        }

        // Fetch each movie in database order and keep the API token in the server request.
        // this is going to murder the api if scaled. when you test the watchlist function, dont add more than a few movies to the list
        foreach ($tmdbIds as $tmdbId) {
            $curl = curl_init(
                'https://api.themoviedb.org/3/movie/' . $tmdbId
            );
            if ($curl === false) {
                throw new RuntimeException('Unable to initialize the TMDB request.');
            }

            curl_setopt_array($curl, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    'Authorization: Bearer ' . $tmdbToken,
                    'Accept: application/json',
                ],
            ]);

            $responseBody = curl_exec($curl);
            $statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $curlError = curl_error($curl);
            curl_close($curl);

            // Treat transport, HTTP, and malformed-response failures as upstream errors.
            if ($responseBody === false) {
                throw new RuntimeException('TMDB request failed: ' . $curlError);
            }

            if ($statusCode !== 200) {
                throw new RuntimeException('TMDB returned HTTP ' . $statusCode . '.');
            }

            $movie = json_decode($responseBody, true);
            if (!is_array($movie) || json_last_error() !== JSON_ERROR_NONE) {
                throw new RuntimeException('TMDB returned invalid JSON.');
            }

            // These fields match the movie card contract used by watchLater.js.
            $movies[] = [
                'id' => $tmdbId,
                'title' => $movie['title'] ?? 'Untitled',
                'poster_url' => !empty($movie['poster_path'])
                    ? 'https://image.tmdb.org/t/p/w500' . $movie['poster_path']
                    : null,
                'vote_average' => $movie['vote_average'] ?? null,
                'release_date' => $movie['release_date'] ?? null,
            ];
        }
    }

    echo json_encode([
        'success' => true,
        'movies' => $movies
    ], JSON_UNESCAPED_SLASHES);
} catch (mysqli_sql_exception $e) { // -------------------------------------------------- fail 
    error_log('Get watchlist database error: ' . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'movies' => [],
        'message' => 'Unable to retrieve your watchlist.'
    ]);
} catch (RuntimeException $e) {
    // A failed TMDB lookup prevents returning a misleading, partially populated list.
    error_log('Get watchlist TMDB error: ' . $e->getMessage());

    http_response_code(502);
    echo json_encode([
        'success' => false,
        'movies' => [],
        'message' => 'Unable to retrieve movie details.'
    ]);
}

// db disconnect
$conn->close();