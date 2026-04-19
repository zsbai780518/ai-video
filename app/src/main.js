import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import { StatusBar, Style } from '@capacitor/status-bar'
import { App as CapApp } from '@capacitor/app'

// 初始化 Capacitor 插件
async function initApp() {
  try {
    await StatusBar.setStyle({ style: Style.Dark })
    await StatusBar.setBackgroundColor({ color: '#667eea' })
  } catch (e) {
    console.log('Status bar not available (web)')
  }

  // 监听返回键
  CapApp.addListener('backButton', ({ canGoBack }) => {
    if (canGoBack) {
      router.back()
    } else {
      CapApp.exitApp()
    }
  })
}

const app = createApp(App)
app.use(router)
app.mount('#app')
initApp()
