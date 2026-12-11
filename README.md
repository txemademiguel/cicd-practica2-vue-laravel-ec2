# 🚀 Práctica Full-Stack: Vue 3 + Laravel + MySQL con Docker Compose y CI/CD en AWS EC2

Este repositorio contiene la estructura completa para realizar la práctica de despliegue continuo de una aplicación multicontenedor.

## 🏗️ Arquitectura
* **Frontend:** SPA en Vue.js 3 compilada con Vite y servida por Nginx.
* **Backend:** API REST en Laravel (PHP 8.3-FPM) con PDO MySQL.
* **Base de Datos:** MySQL 8.0 con volumen persistente y credenciales gestionadas por Docker Secrets.
* **Proxy Inverso:** Nginx expuesto en el puerto `8080` de la EC2.
* **CI/CD:** Workflow de GitHub Actions con ejecutor autohospedado (*Self-Hosted Runner*).

## 🚀 Despliegue en AWS EC2

1. Clona este repositorio en tu servidor EC2 o deja que GitHub Actions ejecute el despliegue automático tras hacer `git push origin main`.
2. Para probar en local o manualmente en la EC2:
   ```bash
   docker compose up -d --build
   ```
3. Accede en el navegador a `http://<IP_PUBLICA_EC2>:8080`.
