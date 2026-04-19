import { createRouter, createWebHashHistory } from 'vue-router'
import Home from './pages/Home.vue'
import Create from './pages/Create.vue'
import Works from './pages/Works.vue'
import Profile from './pages/Profile.vue'

const routes = [
  { path: '/', name: 'Home', component: Home },
  { path: '/create', name: 'Create', component: Create },
  { path: '/works', name: 'Works', component: Works },
  { path: '/profile', name: 'Profile', component: Profile }
]

const router = createRouter({
  history: createWebHashHistory(),
  routes
})

export default router
