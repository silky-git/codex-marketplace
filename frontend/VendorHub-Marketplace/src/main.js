import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import './styles/app.css'
import { installGlobalErrorHandling } from './security/errors'

const app = createApp(App)
installGlobalErrorHandling(app)
app.use(router).mount('#app')
