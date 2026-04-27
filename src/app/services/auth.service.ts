import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';

@Injectable({
  providedIn: 'root'
})
export class AuthService {

  private API = 'http://localhost/sistema-soporte/api/auth.php';

  constructor(private http: HttpClient) { }

  // LOGIN
  login(usuario: string, password: string) {
    return this.http.post(this.API, {
      action: 'login',
      usuario,
      password
    });
  }

  // RECUPERAR PASSWORD
  recuperarPassword(email: string) {
    return this.http.post(this.API, {
      action: 'recuperar',
      email
    });
  }

  // RESET PASSWORD
  resetPassword(token: string, password: string) {
    return this.http.post(this.API, {
      action: 'reset',
      token,
      password
    });
  }
}