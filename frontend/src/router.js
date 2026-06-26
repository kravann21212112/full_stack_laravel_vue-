import { createRouter, createWebHistory } from 'vue-router'

import Home         from './pages/Home.vue'
import Products     from './pages/Products.vue'
import ProductDetail from './pages/ProductDetail.vue'
import Login        from './pages/Login.vue'
import Register     from './pages/Register.vue'
import Wishlist     from './pages/Wishlist.vue'
import Cart         from './pages/Cart.vue'
import Checkout     from './pages/Checkout.vue'
import Orders       from './pages/Orders.vue'
import Profile      from './pages/Profile.vue'

const routes = [
  { path: '/',             component: Home },
  { path: '/products',     component: Products },
  { path: '/products/:id', component: ProductDetail },
  { path: '/login',        component: Login },
  { path: '/register',     component: Register },
  { path: '/wishlist',     component: Wishlist,  meta: { auth: true } },
  { path: '/cart',         component: Cart,      meta: { auth: true } },
  { path: '/checkout',     component: Checkout,  meta: { auth: true } },
  { path: '/orders',       component: Orders,    meta: { auth: true } },
  { path: '/profile',      component: Profile,   meta: { auth: true } },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach((to, from, next) => {
  if (to.meta.auth && !localStorage.getItem('token')) next('/login')
  else next()
})

export default router
