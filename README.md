# ☕ COMCAFE — Sistema de Compra y Liquidación de Café

Aplicación web full-stack desarrollada para gestionar la compra, análisis físico de calidad, liquidación dinámica por factor de rendimiento y humedad, control de caficultores y generación de comprobantes en PDF para comercializadoras de café pergamino seco, pasilla y consumo.

---

## 🚀 Características Principales

* **Autenticación y Control de Sesión:** Registro e inicio de sesión con contraseñas encriptadas (`password_hash` / `password_verify`), manejo de sesiones PHP y protección de rutas en el frontend.
* **Parámetros Dinámicos del Día:** Panel rápido en el encabezado para actualizar el valor de la carga de café (125 Kg) directamente en MySQL, recalculando automáticamente el precio base por kilogramo.
* **Liquidación Automática en Tiempo Real:**
  * Descuento automático de tara según el número de sacos (`1.0 Kg/saco`).
  * Cálculo de peso neto (`Peso Bruto - Tara`).
  * Bonificación o castigo según el **Factor de Rendimiento** (base 94).
  * Alerta visual y descuento automático cuando la **Humedad** supera el límite permitido (`12.0%`).
* **Gestión de Caficultores:** Autocompletado de nombre y finca al digitar la cédula/NIT, con registro automático en base de datos si el proveedor es nuevo.
* **Historial y Facturación PDF:** Registro persistente de todas las compras en MySQL y generación de tirilla/comprobante numerado (`factura.html`) listo para imprimir o exportar a PDF.

---

## 🛠️ Stack Tecnológico

* **Frontend:** HTML5, CSS3 (variables personalizadas y diseño responsivo), JavaScript ES6+ (módulos y `Fetch API`).
* **Backend:** PHP 8+ bajo arquitectura MVC (Modelos, Controladores y Vistas/Middleware).
* **Base de Datos:** MySQL / MariaDB mediante **PDO** con consultas preparadas para prevenir inyección SQL.
* **Servidor Local & Control de Versiones:** Apache (XAMPP) y Git / GitHub.

---
## ⚙️ Instalación y Ejecución en Local (XAMPP)

1. **Ubicar el proyecto:** Clona o copia la carpeta `COMCAFE` dentro del directorio `htdocs` de XAMPP (`C:\xampp\htdocs\COMCAFE`).
2. **Iniciar servicios:** Abre el Panel de Control de XAMPP e inicia los módulos **Apache** y **MySQL**.
3. **Crear e importar la base de datos:**
   - Ingresa en tu navegador a `http://localhost/phpmyadmin`.
   - Crea una nueva base de datos llamada **`comcafe_db`** (cotejamiento `utf8mb4_unicode_ci`).
   - Selecciona `comcafe_db`, ve a la pestaña **Importar**, selecciona el archivo `database/comcafe_db.sql` y haz clic en **Importar**.
4. **Abrir la aplicación:** Accede en tu navegador a `http://localhost/COMCAFE/login.html` para iniciar sesión (o `http://localhost/COMCAFE/`).

## 📂 Estructura del Proyecto

```text
COMCAFE/
├── controladores/
│   ├── CaficultorController.php   # Consulta y registro de caficultores
│   ├── CompraController.php       # Registro y listado de liquidaciones
│   ├── LoginController.php        # Autenticación y creación de sesión
│   ├── LogoutController.php       # Cierre de sesión
│   ├── ParametroController.php    # Lectura y actualización del precio de carga
│   └── RegistroController.php     # Creación de usuarios operadores
├── css/
│   ├── estilos.css                # Estilos globales y paleta institucional
│   └── liquidacion.css            # Estilos específicos del módulo de compra
├── docs/                          # Documentación técnica y diagramas UML
├── js/
│   ├── caficultores.js            # Lógica de búsqueda/registro de proveedores
│   └── liquidacion.js             # Motor de cálculo, historial y parámetros
├── modelos/
│   ├── Caficultor.php             # Modelo PDO para tabla caficultores
│   ├── Compra.php                 # Modelo PDO para tabla compras
│   ├── Conexion.php               # Conexión centralizada PDO a MySQL
│   ├── Parametro.php              # Modelo PDO para parámetros del día
│   └── Usuario.php                # Modelo PDO para autenticación
├── index.html                     # Panel principal de compra y liquidación
├── login.html                     # Pantalla de inicio de sesión
├── registro.html                  # Formulario de registro de operadores
├── factura.html                   # Comprobante de liquidación imprimible / PDF
└── README.md                      # Documentación del proyecto