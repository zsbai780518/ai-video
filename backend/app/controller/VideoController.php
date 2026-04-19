<?php
/**
 * 视频生成控制器
 */

namespace app\controller;

class VideoController
{
    /**
     * 生成视频
     */
    public function generate()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        
        // 参数验证
        $required = ['type', 'content'];
        foreach ($required as $field) {
            if (empty($input[$field])) {
                return json([
                    'code' => 400,
                    'msg' => "缺少必要参数：{$field}",
                    'data' => null
                ]);
            }
        }
        
        // 创建任务
        $taskId = uniqid('task_');
        
        // 调用 happyhorse 模型
        $modelService = new \app\service\HappyhorseService();
        $result = $modelService->generate($input);
        
        return json([
            'code' => 200,
            'msg' => '任务创建成功',
            'data' => [
                'task_id' => $taskId,
                'status' => 'processing',
                'progress' => 0,
                'estimated_time' => 60,
                'video_url' => null
            ]
        ]);
    }
    
    /**
     * 查询任务状态
     */
    public function getTask($id)
    {
        // 模拟任务状态
        $status = 'processing';
        $progress = rand(0, 100);
        
        if ($progress >= 100) {
            $status = 'completed';
        }
        
        return json([
            'code' => 200,
            'msg' => 'success',
            'data' => [
                'task_id' => $id,
                'status' => $status,
                'progress' => $progress,
                'video_url' => $status === 'completed' ? 'https://example.com/video.mp4' : null
            ]
        ]);
    }
}
