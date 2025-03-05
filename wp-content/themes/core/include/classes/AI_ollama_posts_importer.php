<?php
class OllamaRewriter
{
    private $apiUrl = "http://localhost:11434/api/generate";
    private $model = "gemma2:9b";
    private $stream = false;
    private $maxTokens = 50;
    private $temperature = 0.3;
    private $prompt;


    public function __construct($prompt,$args = [])
    {
        $this->prompt = $prompt;
        if(!empty($args["apiUrl"])){
            $this->apiUrl = $args["apiUrl"];
        }
        if(!empty($args["model"])){
            $this->model = $args["model"];
        }
        if(!empty($args["stream"])){
            $this->stream = $args["stream"];
        }
        if(!empty($args["maxTokens"])){
            $this->maxTokens = $args["maxTokens"];
        }
        if(!empty($args["temperature"])){
            $this->temperature = $args["temperature"];
        }
    }

    public function rewrite_text($text,$maxTokens = 0,$temperature = 0)
    {
        if($maxTokens){
            $this->maxTokens = $maxTokens;
        }
        if($temperature){
            $this->temperature = $temperature;
        }
        $prompt = $this->build_prompt($text);
        $response = $this->send_request($prompt);
        return $this->parse_response($response);
    }

    private function build_prompt($text){
        $prompt = str_replace("%%original_text%%", $text, $this->prompt);
        return $prompt;
    }

    private function send_request($prompt)
    {
        $payload = [
            'model' => $this->model,
            'prompt' => $prompt,
            'stream' => $this->stream,
            'max_tokens' => $this->maxTokens,
            'temperature' => $this->temperature
        ];

     
        $ch = curl_init($this->apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, JSON_UNESCAPED_UNICODE));

        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            error_log('CURL Error: ' . curl_error($ch));
            curl_close($ch);
            return null;
        }
        return $response;
    }

    private function parse_response($response)
    {
        if (!$response) {
            return ['success' => false, 'error' => 'Empty response from API'];
        }
        $parsedJson = json_decode($response, true);
        if ($parsedJson['done']) {
            return ['success' => true, 'created_at' => $parsedJson['created_at'], "response" => $parsedJson["response"]];
        }
        return ['success' => false, 'error' => 'Failed to process response'];
    }
}
