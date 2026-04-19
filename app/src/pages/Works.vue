<template>
  <div class="page works-page">
    <!-- 作品列表 -->
    <div class="works-list" v-if="works.length > 0">
      <div class="work-card" v-for="(work, i) in works" :key="i">
        <div class="work-cover">
          <span class="cover-icon">🎬</span>
          <button class="play-btn">▶</button>
        </div>
        <div class="work-info">
          <div class="work-title">{{ work.title }}</div>
          <div class="work-meta">
            <span>📅 {{ work.date }}</span>
            <span>⏱ {{ work.duration }}</span>
          </div>
          <div class="work-stats">
            <span>👁 {{ work.views }}</span>
            <span>❤️ {{ work.likes }}</span>
            <span>💬 {{ work.comments }}</span>
          </div>
        </div>
        <div class="work-actions">
          <button class="action-btn" @click="downloadWork">⬇️</button>
          <button class="action-btn" @click="shareWork">📤</button>
          <button class="action-btn" @click="deleteWork(i)">🗑️</button>
        </div>
      </div>
    </div>

    <!-- 空状态 -->
    <div class="empty-state" v-else>
      <div class="empty-icon">🎬</div>
      <div class="empty-title">还没有作品</div>
      <div class="empty-desc">快去创作你的第一个 AI 视频吧</div>
      <button class="btn-primary" @click="$router.push('/create')">开始创作</button>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Works',
  data() {
    return {
      works: [
        {
          title: 'AI 生成的第一个视频',
          date: '2026-04-19',
          duration: '15 秒',
          views: '128',
          likes: '23',
          comments: '5'
        }
      ]
    }
  },
  methods: {
    downloadWork() {
      alert('开始下载')
    },
    shareWork() {
      alert('分享功能开发中')
    },
    deleteWork(index) {
      if (confirm('确定要删除这个作品吗？')) {
        this.works.splice(index, 1)
        alert('已删除')
      }
    }
  }
}
</script>

<style scoped>
.works-page {
  padding: 16px;
}

.works-list {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.work-card {
  background: white;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}

.work-cover {
  position: relative;
  height: 240px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  display: flex;
  align-items: center;
  justify-content: center;
}

.cover-icon {
  font-size: 80px;
}

.play-btn {
  position: absolute;
  width: 60px;
  height: 60px;
  background: rgba(255,255,255,0.9);
  border-radius: 50%;
  border: none;
  font-size: 28px;
  color: #667eea;
}

.work-info {
  padding: 16px;
}

.work-title {
  font-size: 17px;
  font-weight: bold;
  color: #333;
  margin-bottom: 8px;
}

.work-meta {
  display: flex;
  gap: 16px;
  margin-bottom: 8px;
  font-size: 13px;
  color: #999;
}

.work-stats {
  display: flex;
  gap: 16px;
  font-size: 13px;
  color: #666;
}

.work-actions {
  display: flex;
  justify-content: flex-end;
  padding: 10px 16px 16px;
  gap: 12px;
}

.action-btn {
  width: 40px;
  height: 40px;
  background: #f5f5f5;
  border-radius: 50%;
  border: none;
  font-size: 20px;
}

.empty-state {
  text-align: center;
  padding: 80px 20px;
}

.empty-icon {
  font-size: 80px;
  margin-bottom: 16px;
}

.empty-title {
  font-size: 22px;
  font-weight: bold;
  color: #333;
  margin-bottom: 8px;
}

.empty-desc {
  font-size: 15px;
  color: #999;
  margin-bottom: 30px;
}

.btn-primary {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border-radius: 50px;
  padding: 14px 40px;
  font-size: 16px;
  font-weight: bold;
  border: none;
}
</style>
