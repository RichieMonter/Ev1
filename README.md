# Sistema Halcón — Evidencia CRM & Logística

Web application developed with **Laravel**, **Blade**, **Vue.js**, and **MySQL** to manage customer orders across operational roles and provide real-time public order tracking for customers.

## Descripción del Proyecto
Sistema de gestión de logística y seguimiento de entregas ("Sistema Halcón") diseñado para administrar clientes, roles de usuario, órdenes de compra, productos e inventario, adjuntando evidencia fotográfica y registro de estados de entrega.

## Tecnologías Utilizadas
- **Backend:** PHP, Laravel Framework
- **Frontend:** Blade Templates, Vue.js, Vite
- **Database:** MySQL (with relational tables for roles, users, customers, and orders, plus logical deletion via `deleted_at`)
- **Testing:** PHPUnit / Laravel Feature Tests

## Diagrama Entidad-Relación (ERD)
```mermaid
erDiagram
    ROLE ||--o{ USER : "has many"
    USER ||--o{ ORDER : "creates"
    CUSTOMER ||--o{ ORDER : "places"
    ORDER ||--o{ ORDER_DETAIL : "contains"
    PRODUCT ||--o{ ORDER_DETAIL : "included in"
    ORDER ||--o{ EVIDENCE : "has"

    ROLE {
        int id PK
        string department_name
    }
    USER {
        int id PK
        int role_id FK
        string username
        string password_hash
    }
    CUSTOMER {
        int customer_number PK
        string company_name
        string fiscal_data
        string delivery_address
    }
    ORDER {
        int invoice_number PK
        int customer_number FK
        int created_by_user_id FK
        date order_date
        text notes
        string current_status
        boolean is_deleted
    }
    ORDER_DETAIL {
        int id PK
        int invoice_number FK
        int product_id FK
        int quantity
        decimal unit_price
    }
    PRODUCT {
        int id PK
        string name
        decimal price
        int stock
    }
    EVIDENCE {
        int id PK
        int invoice_number FK
        string photo_url
        datetime uploaded_at
    }
```

## Evidence 2 - REST API Implementation

Backend update for **Sistema Halcón** implementing REST API endpoints for Users and Orders management.

### Available API Endpoints

#### Users (`/api/users`)
- **GET `/api/users`**: Retrieves a list of all users, including active and inactive users.
- **GET `/api/users/{id}`**: Retrieves information for a specific user.
- **POST `/api/users`**: Creates a new user.
- **PUT `/api/users/{id}`**: Updates basic information for a user.
- **PATCH `/api/users/{id}/deactivate`**: Changes a user's status to inactive.

#### Orders (`/api/orders`)
- **GET `/api/orders`**: Retrieves all orders, ordered from newest to oldest.
- **GET `/api/orders/{id}`**: Retrieves a specific order by ID.
- **GET `/api/orders/invoice/{invoice}`**: Searches for an order using its invoice number.
- **POST `/api/orders`**: Creates a new order.
- **PUT `/api/orders/{id}`**: Updates an existing order's information or status.
- **DELETE `/api/orders/{id}`**: Logically deletes (archives) an order.
- **GET `/api/orders/archived`**: Retrieves a list of all archived orders.

## Installation & Configuration
1. Clone the repository:
   ```bash
   git clone <repository-url>
   cd <project-folder>
   ```
2. Install PHP and Node.js dependencies:
   ```bash
   composer install
   npm install
   ```
3. Create your environment file from the template and generate the application key (never commit real credentials or secrets):
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Configure your database connection variables (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) inside `.env`.

## Database Setup & Running the Application
1. Run migrations and seed initial roles/users:
   ```bash
   php artisan migrate:fresh --seed
   ```
2. Start the backend server and frontend asset bundler in separate terminals:
   ```bash
   php artisan serve
   npm run dev
   ```
   *(Or build production assets with `npm run build`.)*

## Default Administrator Access
Seeded users are configured via `UserSeeder` using environment variables or non-production local defaults (such as `SEED_USER_PASSWORD` in `.env` for local development). An **Administrator** account can manage employee accounts, assign department roles, and oversee order operations. For production environments, create and rotate strong credentials directly in the database or admin panel.

## User Roles
- **Administrator:** Manages employees, assigns roles, and has full administrative visibility.
- **Sales:** Creates new orders (starting as `Ordered`), manages customer information, handles logical deletions/restorations, and views sales workflows.
- **Purchasing:** Accesses the purchasing department module according to role permissions.
- **Warehouse:** Reviews orders and updates preparation status (`In process` / `In route`).
- **Route:** Updates order distribution and marks shipments as `Delivered`.

## Order Lifecycle
1. **Ordered:** Default initial status assigned automatically when a new order is created.
2. **In process:** Order is being prepared by Warehouse.
3. **In route:** Order is dispatched for delivery.
4. **Delivered:** Delivery is completed; searching by **Customer Number** and **Invoice Number** on the public tracking page displays `Delivered`.