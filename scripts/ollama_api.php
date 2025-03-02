<?php
echo json_encode(['errossr' => 'No promsssspt provided']);

 die;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    // Get the input from the request
    $input = json_decode(file_get_contents('php://input'), true);

    if (!isset($input['prompt'])) {
        echo json_encode(['error' => 'No prompt provided']);
        exit;
    }

    $prompt = escapeshellarg($input['prompt']);

    // Execute modele command on the host system
    $command = 'echo "'.$prompt.'" | sudo ollama run gemma2:9b';
   
    $output = shell_exec($command);

    if ($output) {
        echo json_encode(['response' => $output]);
    } else {
        echo json_encode(['error' => 'Failed to generate text']);
    }
} else {
    echo json_encode(['error' => 'Invalid request method']);
}