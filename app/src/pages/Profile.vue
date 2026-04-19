<template>
  <div class="page profile-page">
    <!-- 用户信息 -->
    <div class="user-card">
      <div class="avatar">👤</div>
      <div class="user-info">
        <div class="username">未登录</div>
        <div class="user-desc">登录同步云端作品</div>
      </div>
      <button class="login-btn" @click="login">登录</button>
    </div>

    <!-- 会员信息 -->
    <div class="card vip-card">
      <div class="vip-header">
        <span class="vip-icon">👑</span>
        <div class="vip-info">
          <div class="vip-title">开通会员</div>
          <div class="vip-desc">无限生成 · 高清画质 · 无水印</div>
        </div>
      </div>
      <button class="vip-btn" @click="openVip">立即开通</button>
    </div>

    <!-- 功能菜单 -->
    <div class="menu-list">
      <div class="menu-item" @click="alert('设置开发中')">
        <span class="menu-icon">⚙️</span>
        <span class="menu-text">设置</span>
        <span class="menu-arrow">›</span>
      </div>
      <div class="menu-item" @click="alert('帮助开发中')">
        <span class="menu-icon">❓</span>
        <span class="menu-text">帮助与反馈</span>
        <span class="menu-arrow">›</span>
      </div>
      <div class="menu-item" @click="alert('关于开发中')">
        <span class="menu-icon">ℹ️</span>
        <span class="menu-text">关于我们</span>
        <span class="menu-arrow">›</span>
      </div>
      <div class="menu-item" @click="checkUpdate">
        <span class="menu-icon">🔄</span>
        <span class="menu-text">检查更新</span>
        <span class="menu-tag">v1.0.0</span>
      </div>
    </div>

    <!-- 统计 -->
    <div class="stats-card">
      <div class="stat-item">
        <div class="stat-value">{{ stats.videoCount }}</div>
        <div class="stat-label">生成视频</div>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
        <div class="stat-value">{{ stats.totalViews }}</div>
        <div class="stat-label">总播放</div>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
        <div class="stat-value">{{ stats.totalLikes }}</div>
        <div class="stat-label">总点赞</div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Profile',
  data() {
    return {
      isLoggedIn: false,
      stats: {
        videoCount: 0,
        totalViews: 0,
        totalLikes: 0
      }
    }
  },
  methods: {
    login() {
      alert('登录功能开发中')
    },
    openVip() {
      alert('会员功能开发中')
    },
    checkUpdate() {
      alert('已是最新版本 v1.0.0')
    }
  }
}
</script>

<style scoped>
.profile-page {
  padding: 16px;
  background: #f5f5f5;
  min-height: 100vh;
}

.user-card {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 20px;
  padding: 24px 20px;
  display: flex;
  align-items: center;
  margin-bottom: 12px;
}

.avatar {
  width: 70px;
  height: 70px;
  background: rgba(255,255,255,0.3);
  border-radius: 50%;
  text-align: center;
  line-height: 70px;
  font-size: 36px;
  margin-right: 16px;
}

.user-info {
  flex: 1;
}

.username {
  font-size: 20px;
  font-weight: bold;
  color: white;
  margin-bottom: 4px;
}

.user-desc {
  font-size: 13px;
  color: rgba(255,255,255,0.8);
}

.login-btn {
  background: rgba(255,255,255,0.3);
  color: white;
  padding: 10px 20px;
  border-radius: 50px;
  font-size: 14px;
  border: none;
}

.card {
  background: white;
  border-radius: 16px;
  padding: 16px;
  margin-bottom: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}

.vip-card {
  background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
}

.vip-header {
  display: flex;
  align-items: center;
  margin-bottom: 12px;
}

.vip-icon {
  font-size: 40px;
  margin-right: 12px;
}

.vip-info {
  flex: 1;
}

.vip-title {
  font-size: 18px;
  font-weight: bold;
  color: #333;
  margin-bottom: 4px;
}

.vip-desc {
  font-size: 13px;
  color: #666;
}

.vip-btn {
  background: #333;
  color: #ffd700;
  text-align: center;
  padding: 12px;
  border-radius: 50px;
  font-size: 15px;
  font-weight: bold;
  border: none;
  width: 100%;
}

.menu-list {
  background: white;
  border-radius: 16px;
  overflow: hidden;
  margin-bottom: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}

.menu-item {
  display: flex;
  align-items: center;
  padding: 18px 16px;
  border-bottom: 1px solid #f0f0f0;
}

.menu-item:last-child {
  border-bottom: none;
}

.menu-icon {
  font-size: 26px;
  margin-right: 12px;
}

.menu-text {
  flex: 1;
  font-size: 16px;
  color: #333;
}

.menu-arrow {
  font-size: 24px;
  color: #ccc;
}

.menu-tag {
  background: #f0f0f0;
  color: #666;
  padding: 4px 12px;
  border-radius: 50px;
  font-size: 12px;
}

.stats-card {
  background: white;
  border-radius: 16px;
  padding: 20px;
  display: flex;
  justify-content: space-around;
  align-items: center;
  box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}

.stat-item {
  text-align: center;
}

.stat-value {
  font-size: 26px;
  font-weight: bold;
  color: #667eea;
  margin-bottom: 4px;
}

.stat-label {
  font-size: 13px;
  color: #999;
}

.stat-divider {
  width: 1px;
  height: 50px;
  background: #f0f0f0;
}
</style>
