# AI 智能视频生成 APP

基于 happyhorse 开源视频大模型的 AI 智能视频生成安卓应用。

## 项目结构

```
ai-video-app/
├── app/                    # 前端应用（Vue3 + Capacitor）
│   ├── src/
│   │   ├── pages/         # 页面组件
│   │   ├── components/    # 公共组件
│   │   ├── App.vue        # 根组件
│   │   ├── main.js        # 入口文件
│   │   └── router.js      # 路由配置
│   ├── android/           # Android 原生项目
│   ├── dist/              # 构建产物
│   └── package.json
├── backend/               # 后台服务（lump PHP）
└── models/                # AI 模型配置
```

## 功能特性

- ✅ 文本生成视频
- ✅ 图片转视频
- ✅ 模板创作
- ✅ AI 智能剪辑
- ✅ 作品管理
- ✅ 个人中心

## 快速打包 APK

### 方式一：使用 Android Studio（推荐）

1. 安装 Android Studio
2. 打开 `app/android` 目录
3. 等待 Gradle 同步完成
4. 点击 Build → Build Bundle(s) / APK(s) → Build APK(s)
5. APK 生成在 `app/android/app/build/outputs/apk/debug/`

### 方式二：使用命令行

```bash
# 确保已安装 Android SDK 和 Gradle
export ANDROID_HOME=/path/to/android-sdk
cd app/android

# Windows
gradlew.bat assembleDebug

# Mac/Linux
./gradlew assembleDebug

# APK 位置：app/build/outputs/apk/debug/app-debug.apk
```

### 方式三：使用 HBuilderX（uni-app 版本）

如需使用 uni-app 版本，请参考 `frontend-unisave/` 目录。

## 技术栈

- **前端**: Vue 3 + Vite + Capacitor
- **跨端**: Capacitor 6.0
- **UI**: 自定义组件
- **状态管理**: Vue Reactivity

## 开发指南

```bash
# 安装依赖
cd app
npm install

# 开发模式
npm run dev

# 构建 Web
npm run build

# 同步到 Android
npx cap sync android

# 打开 Android Studio
npx cap open android
```

## API 接口说明

### 视频生成接口

```
POST /api/v1/video/generate
Content-Type: application/json

{
  "type": "text|image|template",
  "content": "文本内容或图片 URL",
  "duration": "10",
  "style": "写实",
  "resolution": "1080P"
}

Response:
{
  "code": 200,
  "data": {
    "taskId": "xxx",
    "status": "processing",
    "videoUrl": "https://..."
  }
}
```

## 下一步

1. 对接 happyhorse 模型 API
2. 实现用户登录系统
3. 添加会员支付功能
4. 完善视频编辑功能

## 许可证

MIT License
