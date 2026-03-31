import { createRouter, createWebHistory } from 'vue-router'


const routes = [

   {
    path: '/',
    name: 'home', 
    component: () => import( '../views/Home.vue')
  },
  {
    path: '/show_data',
    name: 'show_data', 
    component: () => import( '../views/Show_date.vue')
  }
]

const router = createRouter({
  history: createWebHistory(process.env.BASE_URL),
  routes
})

export default router
