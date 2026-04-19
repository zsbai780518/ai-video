<template>
  <div class="page create-page">
    <!-- 类型选择 -->
    <div class="card" v-if="!selectedType">
      <h3 class="section-title">选择创作方式</h3>
      <div class="type-list">
        <div class="type-item" @click="selectType('text')">
          <div class="type-icon">📝</div>
          <div class="type-info">
            <div class="type-name">文本生成视频</div>
            <div class="type-desc">输入脚本或关键词，AI 自动生成</div>
          </div>
        </div>
        <div class="type-item" @click="selectType('image')">
          <div class="type-icon">🖼️</div>
          <div class="type-info">
            <div class="type-name">图片转视频</div>
            <div class="type-desc">上传图片，AI 添加转场特效</div>
          </div>
        </div>
        <div class="type-item" @click="selectType('template')">
          <div class="type-icon">🎬</div>
          <div class="type-info">
            <div class="type-name">模板创作</div>
            <div class="type-desc">选择模板，替换内容快速生成</div>
          </div>
        </div>
      </div>
    </div>

    <!-- 文本生成 -->
    <div class="card" v-if="selectedType === 'text'">
      <h3 class="section-title">文本生成视频</h3>
      <textarea 
        class="input-area" 
        placeholder="请输入视频脚本或关键词..."
        v-model="textInput"
        maxlength="1000"
      ></textarea>
      <div class="options">
        <div class="option-item">
          <span class="option-label">时长</span>
          <select class="picker" v-model="duration">
            <option>5 秒</option>
            <option>10 秒</option>
            <option>15 秒</option>
            <option>30 秒</option>
          </select>
        </div>
        <div class="option-item">
          <span class="option-label">风格</span>
          <select class="picker" v-model="style">
            <option>写实</option>
            <option>卡通</option>
            <option>电影感</option>
            <option>清新</option>
          </select>
        </div>
      </div>
      <button class="btn-primary" @click="generateVideo" :disabled="isGenerating">
        {{ isGenerating ? '生成中...' : '开始生成' }}
      </button>
    </div>

    <!-- 图片转视频 -->
    <div class="card" v-if="selectedType === 'image'">
      <h3 class="section-title">图片转视频</h3>
      <div class="upload-area" @click="chooseImage">
        <div class="upload-icon">📷</div>
        <div class="upload-text">点击上传图片</div>
        <div class="upload-hint">支持 JPG/PNG，最多 9 张</div>
      </div>
      <div class="image-list" v-if="images.length > 0">
        <div class="image-item" v-for="(img, i) in images" :key="i">
          <span class="image-preview">{{ img }}</span>
          <button class="image-delete" @click="removeImage(i)">×</button>
        </div>
      </div>
      <button class="btn-primary" @click="generateVideo" v-if="images.length > 0" :disabled="isGenerating">
        {{ isGenerating ? '生成中...' : '开始生成' }}
      </button>
    </div>

    <!-- 生成进度 -->
    <div class="progress-modal" v-if="isGenerating">
      <div class="progress-content">
        <div class="progress-icon">🎬</div>
        <div class="progress-title">AI 正在生成视频</div>
        <div class="progress-desc">预计需要 30-60 秒</div>
        <div class="progress-bar">
          <div class="progress-fill" :style="{ width: progress + '%' }"></div>
        </div>
        <div class="progress-percent">{{ progress }}%</div>
      </div>
    </div>

    <!-- 返回 -->
    <button class="back-btn" v-if="selectedType" @click="selectedType = null">← 返回选择</button>
  </div>
</template>

<script>
import { Camera } from '@capacitor/camera'

export default {
  name: 'Create',
  data() {
    return {
      selectedType: '',
      textInput: '',
      duration: '10 秒',
      style: '写实',
      images: [],
      isGenerating: false,
      progress: 0
    }
  },
  methods: {
    selectType(type) {
      this.selectedType = type
    },
    async chooseImage() {
      try {
        const result = await Camera.getPhotos({
          quality: 80,
          limit: 9
        })
        this.images = result.photos.map(p => p.base64Data || '📷')
      } catch (e) {
        console.log('选择图片取消')
      }
    },
    removeImage(index) {
      this.images.splice(index, 1)
    },
    generateVideo() {
      this.isGenerating = true
      this.progress = 0
      
      const interval = setInterval(() => {
        this.progress += 5
        if (this.progress >= 100) {
          clearInterval(interval)
          this.isGenerating = false
          alert('生成成功！')
          setTimeout(() => {
            this.$router.push('/works')
          }, 1500)
        }
      }, 500)
    }
  }
}
</script>

<style scoped>
.create-page {
  padding: 16px;
}

.section-title {
  font-size: 18px;
  font-weight: bold;
  color: #333;
  margin-bottom: 12px;
}

.card {
  background: white;
  border-radius: 16px;
  padding: 16px;
  margin-bottom: 16px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}

.type-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.type-item {
  display: flex;
  align-items: center;
  padding: 16px;
  background: #f9f9f9;
  border-radius: 12px;
}

.type-icon {
  font-size: 40px;
  margin-right: 16px;
}

.type-info {
  flex: 1;
}

.type-name {
  font-size: 16px;
  font-weight: bold;
  color: #333;
  margin-bottom: 4px;
}

.type-desc {
  font-size: 13px;
  color: #999;
}

.input-area {
  width: 100%;
  height: 180px;
  background: #f5f5f5;
  border-radius: 12px;
  padding: 16px;
  font-size: 15px;
  margin-bottom: 16px;
  border: none;
  resize: none;
}

.options {
  margin-bottom: 16px;
}

.option-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 0;
  border-bottom: 1px solid #eee;
}

.option-label {
  font-size: 15px;
  color: #666;
}

.picker {
  font-size: 15px;
  color: #007AFF;
  border: none;
  background: none;
}

.upload-area {
  background: #f5f5f5;
  border-radius: 12px;
  padding: 40px 20px;
  text-align: center;
  margin-bottom: 12px;
}

.upload-icon {
  font-size: 50px;
  margin-bottom: 10px;
}

.upload-text {
  font-size: 15px;
  color: #333;
  margin-bottom: 6px;
}

.upload-hint {
  font-size: 13px;
  color: #999;
}

.image-list {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 12px;
}

.image-item {
  position: relative;
  width: 100px;
  height: 100px;
  background: #f5f5f5;
  border-radius: 8px;
}

.image-preview {
  font-size: 50px;
  display: flex;
  align-items: center;
  justify-content: center;
  height: 100%;
}

.image-delete {
  position: absolute;
  top: -6px;
  right: -6px;
  width: 28px;
  height: 28px;
  background: #ff4444;
  color: white;
  border-radius: 50%;
  border: none;
  font-size: 18px;
}

.btn-primary {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border-radius: 50px;
  padding: 16px;
  font-size: 16px;
  font-weight: bold;
  width: 100%;
  border: none;
  margin-top: 12px;
}

.btn-primary:disabled {
  opacity: 0.7;
}

.progress-modal {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0,0,0,0.7);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 999;
}

.progress-content {
  background: white;
  border-radius: 20px;
  padding: 40px 30px;
  width: 80%;
  max-width: 320px;
  text-align: center;
}

.progress-icon {
  font-size: 60px;
  margin-bottom: 16px;
}

.progress-title {
  font-size: 20px;
  font-weight: bold;
  color: #333;
  margin-bottom: 8px;
}

.progress-desc {
  font-size: 14px;
  color: #999;
  margin-bottom: 24px;
}

.progress-bar {
  height: 8px;
  background: #f0f0f0;
  border-radius: 4px;
  overflow: hidden;
  margin-bottom: 10px;
}

.progress-fill {
  height: 100%;
  background: linear-gradient(90deg, #667eea, #764ba2);
  transition: width 0.3s;
}

.progress-percent {
  font-size: 16px;
  color: #667eea;
  font-weight: bold;
}

.back-btn {
  background: none;
  border: none;
  color: #007AFF;
  font-size: 15px;
  padding: 16px;
  width: 100%;
  text-align: center;
}
</style>
