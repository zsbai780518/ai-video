<?php
/**
 * happyhorse 模型服务
 */

namespace app\service;

class HappyhorseService
{
    private $apiUrl;
    private $apiKey;
    
    public function __construct()
    {
        $this->apiUrl = getenv('HAPPYHORSE_API_URL') ?: 'http://localhost:8080';
        $this->apiKey = getenv('HAPPYHORSE_API_KEY');
    }
    
    /**
     * 文本生成视频
     */
    public function textToVideo($text, $options = [])
    {
        return $this->call('/api/generate/text2video', [
            'prompt' => $text,
            'duration' => $options['duration'] ?? 10,
            'style' => $options['style'] ?? 'realistic',
            'resolution' => $options['resolution'] ?? '720p'
        ]);
    }
    
    /**
     * 图片转视频
     */
    public function imageToVideo($images, $options = [])
    {
        return $this->call('/api/generate/image2video', [
            'images' => $images,
            'transition' => $options['transition'] ?? 'fade',
            'duration' => $options['duration'] ?? 10
        ]);
    }
    
    /**
     * 视频优化
     */
    public function optimizeVideo($videoUrl, $options = [])
    {
        return $this->call('/api/optimize', [
            'video_url' => $videoUrl,
            'enhance' => $options['enhance'] ?? true,
            'denoise' => $options['denoise'] ?? true
        ]);
    }
    
    /**
     * 调用模型 API
     */
    private function call($endpoint, $data)
    {
        $ch = curl_init($this->apiUrl . $endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey
        ]);
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            throw new \Exception("API 调用失败：{$error}");
        }
        
        return json_decode($response, true);
    }
}
