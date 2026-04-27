export class Login {

  usuario = '';
  password = '';
  error = '';

  // 👇 ESTO VA AQUÍ
  emailRecuperacion = '';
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
            this.error = res.msg || 'Error de login';
          }

        },
        error: () => {
          this.error = 'Error de conexión con el servidor';
        }
      });

  }

  // 👇 ESTE MÉTODO VA AQUÍ ABAJO
  recuperar() {

    this.error = '';
    this.success = '';

    this.auth.recuperarPassword(this.emailRecuperacion)
      .subscribe({
        next: (res: any) => {

          if (res.status === 'ok') {
            this.success = 'Se envió el enlace a tu correo';
          } else {
            this.error = res.msg;
          }

        },
        error: () => {
          this.error = 'Error al enviar correo';
        }
      });

  }

}