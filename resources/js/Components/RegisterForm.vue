<template>
  <div class="register-container">
    <div class="register-box">
      <h2>Registro</h2>

      <form @submit.prevent="register">
        <input type="text" v-model="nombres" placeholder="Nombres" required>
        <input type="text" v-model="apellidos" placeholder="Apellidos" required>
        <input type="text" v-model="documento_identidad" placeholder="Documento" required>

        <!-- Fecha de nacimiento en línea -->
        <div class="fecha-nacimiento-container">
          <label for="fecha_nacimiento">Fecha de nacimiento:</label>
          <input type="date" v-model="fecha_nacimiento" required>
        </div>

        <input type="email" v-model="correo" placeholder="Correo" required>
        <input type="text" v-model="telefono" placeholder="Teléfono" required>
        <input type="text" v-model="direccion" placeholder="Dirección" required>
        <input type="text" v-model="usuario" placeholder="Usuario" required>
        <input type="password" v-model="contraseña" placeholder="Contraseña" required>
        <select v-model="rol" required>
          <option disabled value="">Selecciona un rol</option>
          <option>Cliente</option>
          <option>Administrador</option>
          <option>Recepcionista</option>
        </select>
        <button type="submit">Registrarse</button>
      </form>

      <div v-if="mensaje" :class="['mensaje', mensajeTipo]">{{ mensaje }}</div>

      <p class="text-center">
        ¿Ya tienes cuenta? 
        <a href="/login">Iniciar sesión</a>
      </p>
    </div>
  </div>
</template>


<script>
export default {
  data() {
    return {
      nombres: '', apellidos: '', documento_identidad: '',
      fecha_nacimiento: '', correo: '', telefono: '',
      direccion: '', usuario: '', contraseña: '', rol: '',
      mensaje: '', mensajeTipo: ''
    }
  },
  methods: {
    async register() {
      try {
        const res = await fetch('/api/register', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            nombres: this.nombres,
            apellidos: this.apellidos,
            documento_identidad: this.documento_identidad,
            fecha_nacimiento: this.fecha_nacimiento,
            correo: this.correo,
            telefono: this.telefono,
            direccion: this.direccion,
            usuario: this.usuario,
            contraseña: this.contraseña,
            rol: this.rol
          })
        });

        const data = await res.json();

        if(res.status !== 201){
          this.mensaje = data.message || 'Error en el registro';
          this.mensajeTipo = 'error';
        } else {
          this.mensaje = 'Usuario registrado correctamente';
          this.mensajeTipo = 'exito';
          // Limpiar campos
          this.nombres = this.apellidos = this.documento_identidad = this.fecha_nacimiento =
          this.correo = this.telefono = this.direccion = this.usuario = this.contraseña = this.rol = '';
        }
      } catch(err) {
        this.mensaje = 'Error en la conexión';
        this.mensajeTipo = 'error';
      }
    }
  }
}
</script>
