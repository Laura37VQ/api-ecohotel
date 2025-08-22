<template>
  <div class="login-container">
    <div class="login-box">
      <h2>Iniciar Sesión</h2>

      <form @submit.prevent="login">
        <input type="text" v-model="usuario" placeholder="Usuario o correo" required />
        <input type="password" v-model="contraseña" placeholder="Contraseña" required />
        <button type="submit">Ingresar</button>
      </form>

      <!-- Mensaje de error o éxito -->
      <div v-if="mensaje" :class="['mensaje', mensajeTipo]">{{ mensaje }}</div>

      <!-- Link a registro -->
      <p class="text-center">
        ¿No tienes cuenta? 
        <a href="/register">Regístrate</a>
      </p>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      usuario: '',
      contraseña: '',
      mensaje: '',
      mensajeTipo: ''
    }
  },
  methods: {
    async login() {
      try {
        const res = await fetch('/api/login', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            usuario: this.usuario,
            contraseña: this.contraseña
          })
        });

        const data = await res.json();

        if(!res.ok){
          this.mensaje = data.error || 'Error en la Autenticación';
          this.mensajeTipo = 'error';
        } else {
          this.mensaje = 'Autenticación Satisfactoria ' + '¡Bienvenido ' + data.usuario.usuario + '!';
          this.mensajeTipo = 'exito';
          // Redirigir si quieres
          // window.location.href = '/dashboard';
        }
      } catch(err) {
        this.mensaje = 'Error en la conexión con el servidor';
        this.mensajeTipo = 'error';
      }
    }
  }
}
</script>
