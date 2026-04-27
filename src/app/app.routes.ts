import { Routes } from '@angular/router';
import { Login } from './pages/login/login';
import { Reset } from './pages/reset/reset';

export const routes: Routes = [
    { path: '', component: Login },

    // 🔥 AGREGAR ESTO
    {
        path: 'dashboard', loadComponent: () =>
            import('./pages/dashboard/dashboard').then(m => m.Dashboard)
    },

    { path: 'reset/:token', component: Reset }
];