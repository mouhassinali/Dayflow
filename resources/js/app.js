import { createApp, h } from 'vue'
import { createInertiaApp } from '@inertiajs/vue3'

createInertiaApp({
  resolve: (name) => {
    const pages = import.meta.glob('./Pages/**/*.vue')
    const path = `./Pages/${name}.vue`
    if (!pages[path]) {
      throw new Error(`Page Inertia non trouvée: ${name}`)
    }
    return pages[path]()
  },
  setup({ el, App, props, plugin }) {
    const app = createApp({ render: () => h(App, props) })
    app.use(plugin)
    app.mount(el)
  },
})
