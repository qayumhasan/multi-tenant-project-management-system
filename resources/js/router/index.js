import { createRouter, createWebHistory } from 'vue-router';
import store from '../store';

const Home = { template: '<div>Home route is working.</div>' };

const Login = () => import('../views/Login.vue');
const Register = () => import('../components/Register.vue');
const CompanyList = () => import('../components/CompanyList.vue');
const ProjectList = () => import('../components/ProjectList.vue');
const TaskList = () => import('../components/TaskList.vue');
const TaskDebug = () => import('../components/TaskDebug.vue');
const UserList = () => import('../components/UserList.vue');
const ScrapedDataList = () => import('../components/ScrapedDataList.vue');
const MainLayout = () => import('../layouts/Main.vue');
const RoleList = () => import('../components/RoleList.vue');

const routes = [
    { path: '/', name: 'home', component: Home },
    { path: '/login', name: 'login', component: Login },
    { path: '/register', name: 'register', component: Register },
    { path: '/companies', name: 'companies', component: CompanyList },
    { path: '/companies/:id', name: 'company-details', component: ProjectList, props: true },
    { path: '/projects/:id/tasks', name: 'project-tasks', component: TaskList, props: true },
    { path: '/users', name: 'users', component: UserList },
    { path: '/roles', name: 'roles', component: RoleList },
    { path: '/scraped-data', name: 'scraped-data', component: ScrapedDataList },
];



const router = createRouter({
    history: createWebHistory(),
    routes,
});

// Navigation guards
router.beforeEach(async (to, from, next) => {
    // Initialize auth state if not already done
    if (!store.getters['auth/isAuthenticated'] && localStorage.getItem('token')) {
        await store.dispatch('auth/initializeAuth')
    }

    const isAuthenticated = store.getters['auth/isAuthenticated']

    // Define public routes that don't require authentication
    const publicRoutes = ['/login', '/register']

    // If user is authenticated and trying to access root domain, redirect to dashboard
    if (isAuthenticated && to.path === '/') {
        next('/companies')
        return
    }

    // If trying to access a protected route without being authenticated
    if (!publicRoutes.includes(to.path) && !isAuthenticated) {
        next('/login')
    } else {
        next()
    }
});

export default router;


