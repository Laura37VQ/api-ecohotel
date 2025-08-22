<template>
  <div class="register-box">
    <h2>Registro de Usuario</h2>

    <form @submit.prevent="register">
      <input type="text" v-model="nombres" placeholder="Nombres" required />
      <input type="text" v-model="apellidos" placeholder="Apellidos" required />
      <input type="text" v-model="documento_identidad" placeholder="Documento" required />
      <input type="date" v-model="fecha_nacimiento" required />
      <input type="email" v-model="correo" placeholder="Correo" required />
      <input type="text" v-model="telefono" placeholder="Teléfono" required />
      <input type="text" v-model="direccion" placeholder="Dirección" required />
      <input type="text" v-model="usuario" placeholder="Usuario" required />
      <input type="password" v-model="contraseña" placeholder="Contraseña" required />

      <select v-model="rol" required>
        <option value="">Seleccione rol</option>
        <option value="Cliente">Cliente</option>
        <option value="Administrador">Administrador</option>
        <option value="Recepcionista">Recepcionista</option>
      </select>

      <button type="submit">Registrar</button>
    </form>

    <p v-if="mensaje" :class="mensajeTipo">{{ mensaje }}</p>
  </div>
</template>

<script>
export default {
  data() {
    return {
      nombres: '', apellidos: '', documento_identidad: '', fecha_nacimiento: '',
      correo: '', telefono: '', direccion: '', usuario: '', contraseña: '',
      rol: '', mensaje: '', mensajeTipo: ''
    }
  },
  methods: {
    async register() {
      try {
        const res = await fetch('http://localhost:8000/api/register', {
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

        if(res.ok){
          this.mensaje = 'Usuario registrado correctamente!';
          this.mensajeTipo = 'exito';
          // Limpiar campos si quieres:
          this.nombres = this.apellidos = this.documento_identidad = this.fecha_nacimiento = this.correo = this.telefono = this.direccion = this.usuario = this.contraseña = this.rol = '';
        } else {
          // Si hay errores de validación en Laravel
          const errores = data.errors ? Object.values(data.errors).flat().join(', ') : data.message;
          this.mensaje = errores || 'Error al registrar';
          this.mensajeTipo = 'error';
        }
      } catch(err) {
        this.mensaje = 'Error en la conexión con el servidor';
        this.mensajeTipo = 'error';
      }
    }
  }
}
</script>

<style scoped>
.register-box { max-width: 500px; margin: 50px auto; padding: 2rem; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
input, select { width: 100%; padding: 0.5rem; margin: 0.5rem 0; border: 1px solid #ccc; border-radius: 4px; }
button { width: 100%; padding: 0.5rem; background: #28a745; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
.error { color: red; margin-top: 1rem; }
.exito { color: green; margin-top: 1rem; }
</style>
