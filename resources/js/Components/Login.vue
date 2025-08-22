<template>
  <div>
    <h1>Iniciar Sesión</h1>
    <!-- Formulario de login -->
    <form @submit.prevent="login">
      <input type="text" v-model="usuario" placeholder="Usuario o correo" required /><br>
      <input type="password" v-model="contraseña" placeholder="Contraseña" required /><br>
      <button type="submit">Ingresar</button>
    </form>
    <!-- Mensaje de respuesta del servidor -->
    <p>{{ mensaje }}</p>
  </div>
</template>

<script>
export default {
  data() {
    return {
      usuario: '',      // Campo para usuario o correo
      contraseña: '',   // Campo para contraseña
      mensaje: ''       // Respuesta de la API
    }
  },
  methods: {
    async login() {
      try {
        // Consumimos el endpoint de login en Laravel
        const res = await fetch('/api/login', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ usuario: this.usuario, contraseña: this.contraseña })
        });

        const data = await res.json();

        // Mostramos mensaje de éxito o error
        this.mensaje = res.ok ? data.message : data.error;
      } catch (err) {
        this.mensaje = 'Error al conectar con el servidor';
      }
    }
  }
}
</script>
