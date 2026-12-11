<template>
  <div class="container">
    <h1>🚀 Catálogo de Productos Full-Stack (Vue 3 + Laravel + MySQL)</h1>
    <p class="subtitle">Despliegue Continuo con Docker Compose y GitHub Actions en AWS EC2 By Txema De Miguel</p>

    <div v-if="loading" class="loading">Cargando datos desde la API...</div>
    <div v-else-if="error" class="error">{{ error }}</div>

    <div v-else class="grid">
      <div v-for="producto in productos" :key="producto.id" class="card">
        <h3>{{ producto.nombre }}</h3>
        <p class="price">{{ producto.precio }} €</p>
        <span class="stock">Stock disponible: {{ producto.stock }} uds.</span>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      productos: [],
      loading: true,
      error: null
    }
  },
  mounted() {
    fetch('/api/productos')
      .then(res => res.json())
      .then(data => {
        this.productos = data;
        this.loading = false;
      })
      .catch(err => {
        this.error = 'Error al consultar la API REST backend';
        this.loading = false;
      });
  }
}
</script>

<style>
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; }
.container { max-width: 900px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
h1 { color: #2c3e50; font-size: 24px; margin-bottom: 5px; }
.subtitle { color: #7f8c8d; font-size: 14px; margin-bottom: 25px; }
.grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
.card { border: 1px solid #e1e8ed; border-radius: 8px; padding: 15px; background: #fafbfc; transition: transform 0.2s; }
.card:hover { transform: translateY(-3px); }
.card h3 { margin: 0 0 10px 0; color: #34495e; font-size: 16px; }
.price { font-size: 20px; font-weight: bold; color: #27ae60; margin: 5px 0; }
.stock { font-size: 12px; color: #95a5a6; }
.loading, .error { padding: 20px; text-align: center; }
.error { color: #e74c3c; background: #fdf2f2; border-radius: 6px; }
</style>
