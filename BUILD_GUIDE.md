# APK 打包指南

## 方案一：本地构建（推荐）

### 前置要求

1. **Java 17+**
   - Windows: 从 https://adoptium.net 下载
   - Mac: `brew install openjdk@17`
   - Linux: `sudo apt install openjdk-17-jdk`

2. **Android SDK**
   - 下载 Android Studio: https://developer.android.com/studio
   - 或单独下载命令行工具

3. **Node.js 18+**
   - 从 https://nodejs.org 下载

### 构建步骤

```bash
# 1. 进入项目目录
cd ai-video-app/app

# 2. 安装依赖
npm install

# 3. 构建 Web 资源
npm run build

# 4. 同步到 Android
npx cap sync android

# 5. 进入 Android 目录
cd android

# 6. 构建 APK
# Windows
gradlew.bat assembleDebug

# Mac/Linux
chmod +x gradlew
./gradlew assembleDebug

# 7. APK 位置
# app/build/outputs/apk/debug/app-debug.apk
```

### 构建正式版（签名）

1. 生成签名密钥：
```bash
keytool -genkey -v -keystore my-release-key.jks -keyalg RSA -keysize 2048 -validity 10000 -alias my-alias
```

2. 在 `android/gradle.properties` 添加：
```
RELEASE_STORE_FILE=my-release-key.jks
RELEASE_STORE_PASSWORD=your_password
RELEASE_KEY_ALIAS=my-alias
RELEASE_KEY_PASSWORD=your_password
```

3. 构建：
```bash
./gradlew assembleRelease
```

## 方案二：使用 Android Studio

1. 安装 Android Studio
2. 打开 `ai-video-app/app/android` 目录
3. 等待 Gradle 同步
4. 点击 Build → Build APK
5. APK 在 `app/build/outputs/apk/`

## 方案三：云构建服务

### 使用 GitHub Actions

1. 创建 GitHub 仓库并推送代码
2. 添加 `.github/workflows/android.yml`
3. 推送后自动构建 APK

### 使用 Capacitor Cloud

访问 https://capacitorjs.com/cloud 使用云构建服务。

## 常见问题

### Gradle 下载慢

编辑 `android/build.gradle`，替换仓库地址：
```gradle
maven { url 'https://maven.aliyun.com/repository/google' }
maven { url 'https://maven.aliyun.com/repository/public' }
```

### 内存不足

编辑 `android/gradle.properties`：
```
org.gradle.jvmargs=-Xmx2048m -XX:MaxPermSize=512m
```

### 找不到 Android SDK

设置环境变量：
```bash
export ANDROID_HOME=/path/to/android-sdk
export PATH=$PATH:$ANDROID_HOME/tools:$ANDROID_HOME/platform-tools
```

## 获取帮助

如遇到问题，请查看：
- Capacitor 文档：https://capacitorjs.com/docs
- Android 开发者文档：https://developer.android.com
