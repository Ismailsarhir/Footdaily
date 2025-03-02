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
        $data = json_encode([
            'model'  => 'gemma2:9b',
            'prompt' => $prompt,
            'stream' => false
        ]);

        $ch = curl_init($this->apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        $response = curl_exec($ch);
        var_dump("ayoub");
        var_dump($response);
        
        curl_close($ch);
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
