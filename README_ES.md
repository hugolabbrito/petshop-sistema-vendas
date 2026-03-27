# 🐾 Sistema de Ventas PetShop

Este es un sistema de gestión de ventas simple y eficiente, desarrollado en PHP y MySQL, ideal para pequeñas y medianas tiendas de mascotas (PetShops). Permite el registro de ventas, la gestión de productos, clientes y vendedores, además de proporcionar informes básicos para el seguimiento.

## ✨ Funcionalidades

*   **Dashboard:** Vista general de las ventas diarias y mensuales.
*   **Nueva Venta:** Registro intuitivo de ventas con adición de múltiples artículos, cálculo automático de totales, descuento y selección de cliente/vendedor.
    *   **Registro Rápido:** Agregue nuevos clientes y productos directamente en la pantalla de ventas a través de modales.
    *   **Precio Editable:** Permite ajustar el valor unitario de productos a granel o con precios promocionales en el momento de la venta.
*   **Gestión de Productos:** Registro, edición (nombre, precio, stock) y eliminación de productos. Alerta para productos duplicados.
*   **Gestión de Clientes:** Registro y listado de clientes.
*   **Gestión de Vendedores:** Registro y listado de vendedores.
*   **Informes:** Visualización de ventas por período y vendedor.
*   **Eliminación Segura:** Eliminación de productos sin afectar el historial de ventas (los registros antiguos mantienen el valor e indican "Producto Eliminado").
*   **Zona Horaria:** Configurado para UTC-03:00 (Bahia, Brasil) para registros precisos de fecha y hora.

## 🚀 Tecnologías Utilizadas

*   **Backend:** PHP
*   **Base de Datos:** MySQL/MariaDB
*   **Frontend:** HTML, CSS, JavaScript
*   **Entorno de Desarrollo:** XAMPP (Apache, MySQL)

## ⚙️ Instalación (XAMPP)

Siga los pasos a continuación para configurar el sistema en su entorno XAMPP:

### 1. Requisitos Previos

*   **XAMPP:** Asegúrese de tener XAMPP instalado y funcionando (Apache y MySQL). Descárguelo desde [https://www.apachefriends.org/pt_br/index.html](https://www.apachefriends.org/pt_br/index.html).

### 2. Configuración de la Base de Datos

a.  **Cree la Base de Datos:**
    1.  Abra su navegador y acceda a: `http://localhost/phpmyadmin/`
    2.  En el menú lateral izquierdo, haga clic en **"Nuevo"** o **"Bases de datos"**.
    3.  Cree una nueva base de datos con el nombre `petshop_vendas` y `collation` `utf8mb4_general_ci`.

b.  **Importe la Estructura y los Datos Iniciales:**
    1.  Con la base de datos `petshop_vendas` seleccionada en phpMyAdmin, haga clic en la pestaña **"Importar"**.
    2.  Haga clic en **"Seleccionar archivo"** y seleccione el archivo `petshop_db.sql` (encontrado en la carpeta `sql/` de este proyecto).
    3.  Haga clic en **"Ejecutar"**.

c.  **(Opcional) Aplique Optimizaciones y Correcciones:**
    1.  Después de importar `petshop_db.sql`, importe también el archivo `otimizacao_v9.sql` (también en la carpeta `sql/`). Este script agrega índices para un mejor rendimiento y asegura la eliminación segura de productos.
    2.  Si anteriormente tuvo problemas con la eliminación de productos, ejecute `fix_constraints.sql` (en la carpeta `sql/`) para asegurarse de que la clave externa `id_produto` en la tabla `venda_itens` esté configurada con `ON DELETE SET NULL`.

### 3. Configuración del Sistema Web

a.  **Copie los Archivos:**
    1.  Descomprima el archivo ZIP del sistema.
    2.  Copie todo el contenido de la carpeta `src/` (todos los archivos PHP, CSS, JS) a una nueva carpeta dentro del `htdocs` de su XAMPP. Por ejemplo: `C:\xampp\htdocs\petshop_ventas\`.

b.  **Verifique la Conexión:**
    1.  El archivo `config.php` ya está configurado para el valor predeterminado de XAMPP (`root` sin contraseña).
    2.  Si configuró una contraseña para su usuario `root` de MySQL, edite el archivo `config.php` y cambie la línea `define(\'DB_PASS\', \'\');` a `define(\'DB_PASS\', \'su_contraseña\');`.

### 4. Acceso al Sistema

*   Abra su navegador y acceda a: `http://localhost/petshop_ventas/`

## 📄 Licencia

Este proyecto está licenciado bajo la Licencia MIT. Consulte el archivo [LICENSE](LICENSE) para más detalles.

## 🤝 Contribución

¡Las contribuciones son bienvenidas! No dude en abrir issues o pull requests.

---
