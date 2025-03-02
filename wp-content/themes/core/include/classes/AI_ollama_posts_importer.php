<?php
class OllamaRewriter
{
    private $apiUrl;
    private $prompt;

    public function __construct($prompt, $apiUrl = "http://localhost:8082/ollama_api.php")
    {
        $this->apiUrl = $apiUrl;
        $this->prompt = $prompt;
    }

    public function rewrite_content($title, $text, $description)
    {
        $prompt = str_replace("%%Title%%", $title, $this->prompt);
        $prompt = str_replace("%%Description%%", $description, $prompt);
        $prompt = str_replace("%%Content%%", $text, $prompt);

        $response = $this->send_request($prompt);
        return $this->parse_response($response);
    }

    private function send_request($prompt)
    {
        $url = 'http://tawdife_nginx/ollama_api.php';

        $postData = [
            'model'  => 'gemma2:9b',
            "prompt" => "ayob"
        ];
    
        $curl = curl_init();
    
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($postData, JSON_UNESCAPED_UNICODE),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json'
            ],
        ]);
    
        $response = curl_exec($curl);
        var_dump($response);

        curl_close($curl);
        die;
    
        return $response;
    }

    private function parse_response($response)
    {
        $response = trim($response);

        $parsed_json = json_decode($response, true);

        if (isset($parsed_json['post_title'], $parsed_json['post_content'], $parsed_json['post_description'])) {
            return [
                'post_title' => trim($parsed_json['post_title']),
                'post_content' => trim($parsed_json['post_content']),
                'post_description' => trim($parsed_json['post_description']),
                'success' => true
            ];
        }

        return ['success' => false, 'error' => 'Failed to process response'];
    }
}
