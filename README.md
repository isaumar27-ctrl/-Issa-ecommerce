Issa E-commerce

A Laravel-based e-commerce application that allows customers to browse products, manage shopping carts, and place orders. The application also provides an administrative dashboard for managing products and customer orders.

About the Project

Issa E-commerce is a practical web development project built with Laravel 12. It demonstrates the development of an online shopping system, including customer authentication, product management, shopping cart functionality, checkout, and order management.

Customers can browse published products, add items to their shopping carts, and place orders by submitting their delivery information. Administrators can manage products, control product publication status, and process customer orders.

Features

Customer Features

Browse published products.

View individual product details.

Add products to the shopping cart.

Increase product quantities in the cart.

View shopping cart totals.

Proceed to checkout.

Submit delivery address and phone number.

Place orders.

View individual order details.

Administrator Features

Create new products.

Edit existing products.

Delete products.

Upload and manage product images.

Publish products or save them as drafts.

View customer orders.

View individual order details.

Update order statuses.

Delete orders.

Technologies Used

Backend

PHP

Laravel 12

Frontend

HTML5

CSS3

JavaScript

Blade Templates

Database and Development Tools

SQLite

Vite

Composer

NPM

Git and GitHub

Installation and Setup

Follow these steps to install and run the application locally.

1. Clone the Repository

git clone https://github.com/isaumar27-ctrl/-Issa-ecommerce.git

2. Navigate into the Project Directory

cd Issa-ecommerce

3. Install PHP Dependencies

composer install

4. Install JavaScript Dependencies

npm install

5. Create the Environment File

For Windows Command Prompt:

copy .env.example .env

For macOS or Linux:

cp .env.example .env

6. Generate the Application Key

php artisan key:generate

7. Configure the SQLite Database

The application uses SQLite as its database.

Create an empty database file at:

database/database.sqlite

Configure the database connection in your .env file:

DB_CONNECTION=sqlite

8. Run Database Migrations

php artisan migrate

9. Create the Storage Symbolic Link

php artisan storage:link

10. Start the Development Servers

Start the Laravel development server:

php artisan serve

In a separate terminal, start the Vite development server:

npm run dev

Open the application in your browser:

http://127.0.0.1:8000

Key Laravel Concepts Demonstrated

This project demonstrates practical experience with:

Laravel MVC architecture.

Routing and controllers.

Blade templating.

Authentication and authorization fundamentals.

Middleware and administrative route protection.

CRUD (Create, Read, Update, Delete) operations.

Eloquent ORM and database relationships.

Form validation and mass assignment protection.

File uploads and Laravel storage.

Session-based shopping cart functionality.

Checkout and order management.

Frontend asset management using Vite.

Project Purpose

The purpose of this project is to demonstrate practical Laravel development skills through the design and implementation of an e-commerce application.

It provides hands-on experience in connecting frontend interfaces with backend functionality, managing application data, implementing authentication, and building features commonly found in real-world web applications.

Author

Issa Umar

GitHub: isaumar27-ctrl

License

This project is licensed under the MIT License. See the LICENSE file for details.
