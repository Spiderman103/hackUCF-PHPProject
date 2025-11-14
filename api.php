<?php

header('Content-Type: application/json');

header('Access-Control-Allow-Origin: *');

header('Access-Control-Allow-Methods: GET');

error_log("API called at " . date('Y-m-d H:i:s'));

try {
    $apiUrl = 'https://jsonplaceholder.typicode.com/posts/1';
    
    $response = file_get_contents($apiUrl);
    
    if ($response === FALSE) 
    {
        throw new Exception('Failed to fetch data from JSONPlaceholder API');
    }
    
    $data = json_decode($response, true);
    
    if ($data === NULL) {
        throw new Exception('Failed to decode JSON response');
    }
    
    echo json_encode($data);
    
} catch (Exception $e) 
{
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => $e->getMessage()
    ]);
}
?>