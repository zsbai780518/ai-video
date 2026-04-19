<template>
  <div id="app">
    <router-view />
    <tab-bar v-if="showTabBar" />
  </div>
</template>

<script>
import TabBar from './components/TabBar.vue'

export default {
  components: { TabBar },
  computed: {
    showTabBar() {
      const hiddenRoutes = ['/create']
      return !hiddenRoutes.includes(this.$route.path)
    }
  }
}
</script>

<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  background: #f5f5f5;
  -webkit-font-smoothing: antialiased;
}

#app {
  width: 100%;
  min-height: 100vh;
  padding-bottom: 70px;
}
</style>
