import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { AuthService } from '../../services/auth.service';
import { Router } from '@angular/router';

@Component({
  selector: 'app-login',
  standalone: true,
  imports: [CommonModule, FormsModule],
  templateUrl: './login.html',
  styleUrls: ['./login.scss']
})
export class Login {

  usuario = '';
  password = '';
  emailRecuperacion = '';

  error = '';
  success = '';

  constructor(
    private auth: AuthService,
    private router: Router
  ) { }

  login() {
    this.error = '';

    this.auth.login(this.usuario, this.password)
      .subscribe({
        next: (res: any) => {
          if (res.status === 'ok') {
            localStorage.setItem('user', JSON.stringify(res));
            this.router.navigate(['/dashboard']);
          } else {
            this.error = res.msg;
          }
        },
        error: () => {
          this.error = 'Error de conexión';
        }
      });
  }

  recuperar() {
    this.error = '';
    this.success = '';

    this.auth.recuperarPassword(this.emailRecuperacion)
      .subscribe({
        next: (res: any) => {
          if (res.status === 'ok') {
            this.success = 'Se envió el enlace al correo';
          } else {
            this.error = res.msg;
          }
        },
        error: () => {
          this.error = 'Error de conexión';
        }
      });
  }
}