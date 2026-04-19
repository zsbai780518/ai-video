# happyhorse 视频大模型配置

## 模型概述

happyhorse 是一个开源的视频生成大模型，支持：
- 文本生成视频（Text-to-Video）
- 图片转视频（Image-to-Video）
- 视频优化与增强

## 部署方式

### 方式一：Docker 部署（推荐）

```bash
docker run -d \
  --name happyhorse \
  -p 8080:8080 \
  -v /data/models:/models \
  --gpus all \
  happyhorseai/happyhorse:latest
```

### 方式二：源码部署

```bash
git clone https://github.com/happyhorseai/happyhorse.git
cd happyhorse
pip install -r requirements.txt
python -m happyhorse serve --port 8080
```

## API 接口

### 文本生成视频

```bash
curl -X POST http://localhost:8080/api/generate/text2video \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_API_KEY" \
  -d '{
    "prompt": "一只可爱的小猫在草地上玩耍",
    "duration": 10,
    "style": "realistic",
    "resolution": "720p"
  }'
```

### 图片转视频

```bash
curl -X POST http://localhost:8080/api/generate/image2video \
  -H "Content-Type: application/json" \
  -d '{
    "images": ["url1", "url2", "url3"],
    "transition": "fade",
    "duration": 15
  }'
```

## 模型配置

### 模型文件

```
models/
├── happyhorse-base/        # 基础模型
├── happyhorse-anime/       # 动漫风格
├── happyhorse-realistic/   # 写实风格
└── checkpoints/            # 检查点
```

### 硬件要求

| 配置 | 最低要求 | 推荐配置 |
|------|---------|---------|
| GPU | RTX 3060 12G | RTX 4090 24G |
| 内存 | 32GB | 64GB+ |
| 存储 | 100GB SSD | 500GB NVMe |

## 性能优化

### 量化加速

```bash
# FP16 量化
python quantize.py --model happyhorse-base --precision fp16

# INT8 量化
python quantize.py --model happyhorse-base --precision int8
```

### 批处理

```python
# 配置批处理大小
BATCH_SIZE = 4  # 根据显存调整
```

## 环境变量

```bash
# 模型路径
HAPPYHORSE_MODEL_PATH=/models/happyhorse-base

# API 配置
HAPPYHORSE_API_KEY=your_api_key
HAPPYHORSE_PORT=8080

# 性能配置
HAPPYHORSE_BATCH_SIZE=4
HAPPYHORSE_PRECISION=fp16
```

## 相关资源

- GitHub: https://github.com/happyhorseai/happyhorse
- 文档：https://docs.happyhorse.ai
- 模型下载：https://huggingface.co/happyhorse
