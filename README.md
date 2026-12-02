# Issa E-commerce

About the Project

Issa E-commerce is a Laravel-based online shopping system that allows customers to browse published products, add products to a shopping cart, and place orders.

The system also provides an administration area where administrators can manage products and customer orders.

# Features

# Customer Features

Browse published products.

View individual product details.

Add products to the shopping cart.

Increase product quantities in the cart.

View cart totals.

Proceed to checkout.

Submit delivery address and phone number.

Place orders.

View order details.

# Administrator Features

Create new products.

Edit existing products.

Delete products.

Upload and manage product images.

Publish or save products as drafts.

View customer orders.

View individual order details.

Update order statuses.

Delete orders.

## Technologies Used

PHP

Laravel 12

SQLite

HTML

CSS

JavaScript

Blade Templates

Vite

## Installation and Setup

1. Clone the Repository

git clone YOUR_GITHUB_REPOSITORY_URL

2. Navigate into the Project

cd Issa-ecommerce

3. Install PHP Dependencies

composer install

4. Install JavaScript Dependencies

npm install

5. Create Environment File

copy .env.example .env

6. Generate Application Key

php artisan key:generate

7. Configure the Database

Configure your database settings in the .env file.

This project uses SQLite.

8. Run Database Migrations

php artisan migrate

9. Create Storage Link

php artisan storage:link

10. Start the Development Servers

Run Laravel:

php artisan serve

Run Vite in another terminal:

npm run dev

## Project Purpose

This project demonstrates practical Laravel development concepts, including authentication, role-based access control, middleware, CRUD operations, database relationships, file uploads, session-based shopping carts, and order management.

# Author

Issa Umar

License

This project is licensed under the MIT License.