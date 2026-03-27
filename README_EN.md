# 🐾 PetShop Sales System

This is a simple and efficient sales management system, developed in PHP and MySQL, ideal for small and medium-sized PetShops. It allows for sales registration, product, customer, and vendor management, and provides basic reports for tracking.

## ✨ Features

*   **Dashboard:** Overview of daily and monthly sales.
*   **New Sale:** Intuitive sales registration with multiple item addition, automatic total calculation, discount, and customer/vendor selection.
    *   **Quick Registration:** Add new customers and products directly on the sales screen via modals.
    *   **Editable Price:** Allows adjusting the unit price of bulk products or promotional items at the time of sale.
*   **Product Management:** Register, edit (name, price, stock), and remove products. Alerts for duplicate products.
*   **Customer Management:** Register and list customers.
*   **Vendor Management:** Register and list vendors.
*   **Reports:** View sales by period and vendor.
*   **Safe Deletion:** Remove products without affecting sales history (old records retain value and indicate "Product Removed").
*   **Time Zone:** Configured for UTC-03:00 (Bahia, Brazil) for accurate date and time records.

## 🚀 Technologies Used

*   **Backend:** PHP
*   **Database:** MySQL/MariaDB
*   **Frontend:** HTML, CSS, JavaScript
*   **Development Environment:** XAMPP (Apache, MySQL)

## ⚙️ Installation (XAMPP)

Follow the steps below to set up the system in your XAMPP environment:

### 1. Prerequisites

*   **XAMPP:** Make sure you have XAMPP installed and running (Apache and MySQL). Download it from [https://www.apachefriends.org/pt_br/index.html](https://www.apachefriends.org/pt_br/index.html).

### 2. Database Configuration

a.  **Create the Database:**
    1.  Open your browser and go to: `http://localhost/phpmyadmin/`
    2.  In the left sidebar, click on **"New"** or **"Databases"**.
    3.  Create a new database named `petshop_vendas` with `utf8mb4_general_ci` collation.

b.  **Import Structure and Initial Data:**
    1.  With the `petshop_vendas` database selected in phpMyAdmin, click on the **"Import"** tab.
    2.  Click on **"Choose file"** and select the `petshop_db.sql` file (found in the `sql/` folder of this project).
    3.  Click on **"Execute"**.

c.  **(Optional) Apply Optimizations and Fixes:**
    1.  After importing `petshop_db.sql`, also import the `otimizacao_v9.sql` file (also in the `sql/` folder). This script adds indexes for better performance and ensures safe product deletion.
    2.  If you previously had issues with product deletion, run `fix_constraints.sql` (in the `sql/` folder) to ensure the `id_produto` foreign key in the `venda_itens` table is configured with `ON DELETE SET NULL`.

### 3. Web System Configuration

a.  **Copy Files:**
    1.  Unzip the system ZIP file.
    2.  Copy all content from the `src/` folder (all PHP, CSS, JS files) to a new folder within your XAMPP's `htdocs`. For example: `C:\xampp\htdocs\petshop_sales\`.

b.  **Check Connection:**
    1.  The `config.php` file is already configured for XAMPP's default (`root` without password).
    2.  If you configured a password for your MySQL `root` user, edit the `config.php` file and change the line `define(\'DB_PASS\', \'\');` to `define(\'DB_PASS\', \'your_password\');`.

### 4. Access the System

*   Open your browser and go to: `http://localhost/petshop_sales/`

## 📄 License

This project is licensed under the MIT License. See the [LICENSE](LICENSE) file for more details.

## 🤝 Contribution

Contributions are welcome! Feel free to open issues or pull requests.

---
