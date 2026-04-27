import { Routes } from '@angular/router';
import { Login } from './pages/login/login';
import { Reset } from './pages/reset/reset';

export const routes: Routes = [
    { path: '', component: Login },
    { path: 'reset/:token', component: Reset }
];