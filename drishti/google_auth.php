<?php
session_start();
header('Content-Type: application/json');

try {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!isset($input['id_token'])) {
        echo json_encode(['success' => false, 'message' => 'No ID token received']);
        exit;
    }

    $id_token = $input['id_token'];
    $client_id = '194529553924-pcsveh5giknmjep13jdtc9g4o4v4dddv.apps.googleusercontent.com';

    // Verify token via Google's tokeninfo endpoint
    $verify_url = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($id_token);
    $response = file_get_contents($verify_url);

    if ($response === false) {
        echo json_encode(['success' => false, 'message' => 'Token verification request failed']);
        exit;
    }

    $token_info = json_decode($response, true);

    if (!isset($token_info['aud'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid token response', 'data' => $token_info]);
        exit;
    }

    if (
        $token_info['aud'] === $client_id &&
        isset($token_info['exp']) &&
        $token_info['exp'] > time()
    ) {
        $_SESSION['user_id'] = $token_info['sub'];
        $_SESSION['user_email'] = $token_info['email'];
        $_SESSION['user_name'] = $token_info['name'] ?? '';

        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid client_id or token expired', 'data' => $token_info]);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Exception: ' . $e->getMessage()]);
}
