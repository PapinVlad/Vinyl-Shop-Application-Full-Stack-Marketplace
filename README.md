Backend: PHP (Core logic and routing).

Database: MySQL (Relational schema with 5+ interconnected tables).

Frontend: HTML5, CSS3, JavaScript & jQuery.

Tools: Git, XAMPP environment.


# Test Accounts

```plaintext
Test account, type = user:
login: defaultUser
password: 123456789

login: vladyslav 
password: 123456789

Test account, type = admin:

Login: vlad
Password: 123456



Vinyl Shop Application

Project Overview

The Vinyl Shop Application is an online platform designed to connect vinyl enthusiasts, collectors, and sellers. It provides a seamless experience for users to browse, purchase, and sell vinyl records. The application combines functionality with an intuitive interface, enabling both casual users and dedicated collectors to engage with a vibrant vinyl community.

Features

Public Access

Home Page: Introduces the platform with an "About Us" section and highlights key benefits.

Vinyl Catalogue: Displays a dynamic listing of all available vinyl records with options to filter and search.

Registration and Login: Enables users to create accounts or log in to access additional features.

User Management

User Dashboard: Allows users to manage their vinyl listings and view their purchases.

Account Settings: Provides options to update email addresses, change passwords, and delete accounts.

Vinyl Uploads: Facilitates the listing of new vinyl records for sale, including uploading images and providing details.

Administrative Features

Admin Dashboard: Grants administrators oversight of user activity and listings.

User Management: Tools to promote, demote, or delete users.

Pending Approvals: Allows administrators to review and approve user-uploaded vinyl records before they are publicly visible.

E-commerce Functionality

Buying Process: Users can view detailed vinyl listings, add them to the cart, and proceed to checkout.

Checkout: Secure payment handling and order confirmation.

Payment Handling: Integration for entering billing and shipping information with payment processing.

Technical Details

Architecture

The application uses a simple PHP-based routing mechanism with a routing table that maps clean URLs to their respective handlers.

Security

Prepared Statements: All database interactions use prepared statements to prevent SQL injection.

Input Sanitisation: All user inputs are validated and sanitised to prevent XSS and other attacks.

Session Management: Ensures secure handling of authenticated user sessions.

Database

The database is structured with the following key tables:

user: Stores user information, including roles (admin or regular user).

album: Contains vinyl details such as name, price, condition, and seller ID.

artist: Stores information about the artists.

genre: Holds genre details.

record_label: Stores record label information.

Routing

The application uses a primary router configuration to handle URL parsing and mapping:

Public routes for pages like home, login, and register.

User-specific routes for account and vinyl management.

Admin routes for managing users and approving vinyl records.

Installation

Clone the repository:

git clone <repository-url>

Set up the database using the provided schema.

Configure database credentials in config/dbConfig.php.

Deploy the application to a PHP-compatible web server.

Usage

Navigate to the home page to browse vinyl records.

Register or log in to access the dashboard and manage listings.

Admin users can log in to manage users and approve listings.










