<template>
  <div class="tab-bar">
    <div class="tab-item" :class="{ active: $route.path === '/' }" @click="$router.push('/')">
      <div class="tab-icon">🏠</div>
      <div class="tab-label">首页</div>
    </div>
    <div class="tab-item" :class="{ active: $route.path === '/create' }" @click="$router.push('/create')">
      <div class="tab-icon">✨</div>
      <div class="tab-label">创作</div>
    </div>
    <div class="tab-item" :class="{ active: $route.path === '/works' }" @click="$router.push('/works')">
      <div class="tab-icon">🎬</div>
      <div class="tab-label">作品</div>
    </div>
    <div class="tab-item" :class="{ active: $route.path === '/profile' }" @click="$router.push('/profile')">
      <div class="tab-icon">👤</div>
      <div class="tab-label">我的</div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'TabBar'
}
</script>

<style scoped>
.tab-bar {
  position: fixed;
  bottom: 0;
  left: 0;
  right: 0;
  height: 70px;
  background: #ffffff;
  display: flex;
  justify-content: space-around;
  align-items: center;
  box-shadow: 0 -2px 10px rgba(0,0,0,0.05);
  z-index: 1000;
}

.tab-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 8px 16px;
  color: #999;
  transition: color 0.2s;
}

.tab-item.active {
  color: #667eea;
}

.tab-icon {
  font-size: 28px;
  margin-bottom: 4px;
}

.tab-label {
  font-size: 12px;
}
</style>
