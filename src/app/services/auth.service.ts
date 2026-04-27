import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';

@Injectable({
  providedIn: 'root'
})
export class AuthService {

  private API = 'http://localhost/sistema-soporte/api/';

  constructor(private http: HttpClient) { }

  // =========================
  // LOGIN
  // =========================
  login(usuario: string, password: string) {
    return this.http.post(this.API + 'auth.php', {
      usuario,
      password
    });
  }

  // =========================
  // RECUPERAR CONTRASEÑA
  // =========================
  recuperarPassword(email: string) {
    return this.http.post(this.API + 'recuperar.php', {
      email
    });
  }

  // =========================
  // RESET PASSWORD
  // =========================
  resetPassword(token: string, password: string) {
    return this.http.post(this.API + 'reset.php', {
      token,
      password
    });
  }
}