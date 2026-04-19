<template>
  <div class="page home-page">
    <!-- Banner -->
    <div class="banner">
      <h1 class="banner-title">AI 智能视频生成</h1>
      <p class="banner-subtitle">基于 happyhorse 大模型 · 一键生成精彩视频</p>
    </div>

    <!-- 功能入口 -->
    <div class="function-grid">
      <div class="function-item" @click="goCreate('text')">
        <div class="function-icon">📝</div>
        <div class="function-name">文本生视频</div>
        <div class="function-desc">输入文字，AI 自动生成</div>
      </div>
      <div class="function-item" @click="goCreate('image')">
        <div class="function-icon">🖼️</div>
        <div class="function-name">图片转视频</div>
        <div class="function-desc">上传图片，AI 添加特效</div>
      </div>
      <div class="function-item" @click="goCreate('template')">
        <div class="function-icon">🎬</div>
        <div class="function-name">模板创作</div>
        <div class="function-desc">选择模板，快速生成</div>
      </div>
      <div class="function-item" @click="goCreate('edit')">
        <div class="function-icon">✂️</div>
        <div class="function-name">AI 剪辑</div>
        <div class="function-desc">智能剪辑，优化视频</div>
      </div>
    </div>

    <!-- 热门模板 -->
    <div class="card">
      <h3 class="section-title">🔥 热门模板</h3>
      <div class="template-scroll">
        <div class="template-item" v-for="(item, i) in templates" :key="i">
          <div class="template-cover">{{ item.cover }}</div>
          <div class="template-name">{{ item.name }}</div>
        </div>
      </div>
    </div>

    <!-- 最新作品 -->
    <div class="card">
      <h3 class="section-title">📱 最新作品</h3>
      <div class="works-grid">
        <div class="work-item" v-for="(item, i) in works" :key="i">
          <div class="work-cover">🎬</div>
          <div class="work-title">{{ item.title }}</div>
          <div class="work-stats">
            <span>👁 {{ item.views }}</span>
            <span>❤️ {{ item.likes }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Home',
  data() {
    return {
      templates: [
        { name: '好物推荐', cover: '🛍️' },
        { name: '剧情短片', cover: '🎭' },
        { name: '口播视频', cover: '🎤' },
        { name: '产品展示', cover: '📦' },
        { name: '旅行 Vlog', cover: '✈️' }
      ],
      works: [
        { title: 'AI 生成示例 1', views: '1.2w', likes: '856' },
        { title: 'AI 生成示例 2', views: '8.5k', likes: '623' },
        { title: 'AI 生成示例 3', views: '5.3k', likes: '412' }
      ]
    }
  },
  methods: {
    goCreate(type) {
      this.$router.push({ path: '/create', query: { type } })
    }
  }
}
</script>

<style scoped>
.home-page {
  padding: 0 16px 20px;
}

.banner {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 20px;
  padding: 24px 20px;
  margin: 16px 0 20px;
  color: white;
}

.banner-title {
  font-size: 26px;
  font-weight: bold;
  margin-bottom: 8px;
}

.banner-subtitle {
  font-size: 14px;
  opacity: 0.9;
}

.function-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 12px;
  margin-bottom: 16px;
}

.function-item {
  background: white;
  border-radius: 16px;
  padding: 20px 16px;
  text-align: center;
  box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}

.function-icon {
  font-size: 40px;
  margin-bottom: 8px;
}

.function-name {
  font-size: 16px;
  font-weight: bold;
  color: #333;
  margin-bottom: 4px;
}

.function-desc {
  font-size: 12px;
  color: #999;
}

.card {
  background: white;
  border-radius: 16px;
  padding: 16px;
  margin-bottom: 16px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}

.section-title {
  font-size: 18px;
  font-weight: bold;
  color: #333;
  margin-bottom: 12px;
}

.template-scroll {
  display: flex;
  overflow-x: auto;
  gap: 12px;
  padding-bottom: 8px;
}

.template-item {
  flex-shrink: 0;
  width: 100px;
  text-align: center;
}

.template-cover {
  font-size: 50px;
  background: #f5f5f5;
  border-radius: 12px;
  height: 100px;
  line-height: 100px;
  margin-bottom: 8px;
}

.template-name {
  font-size: 13px;
  color: #666;
}

.works-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 12px;
}

.work-item {
  background: #f9f9f9;
  border-radius: 12px;
  padding: 12px;
}

.work-cover {
  font-size: 40px;
  height: 120px;
  line-height: 120px;
  text-align: center;
  background: #eee;
  border-radius: 8px;
  margin-bottom: 8px;
}

.work-title {
  font-size: 13px;
  color: #333;
  margin-bottom: 6px;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.work-stats {
  font-size: 11px;
  color: #999;
  display: flex;
  justify-content: space-between;
}
</style>
