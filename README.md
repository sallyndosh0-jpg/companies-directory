# 🏢 Companies Directory

A PHP + MySQL web application to manage companies, with user login, search, and full CRUD.

## Features
- User Registration & Login (passwords are hashed with password_hash)
- View all companies with search by name / industry
- Add new company
- View company details - contacts + branches
- Edit company
- Delete company
- Logout

## Technologies
- PHP
- MySQL (phpMyAdmin)
- HTML / CSS
- XAMPP

## How to Run
1. Install XAMPP and start Apache + MySQL
2. Copy this folder to `C:\xampp\htdocs\companies`
3. Open phpMyAdmin at `http://localhost/phpmyadmin`
4. Create database `companies_db`
5. Import `companies_db.sql` (included in this repo)
6. Open browser: `http://localhost/companies/register.php`
7. Create an account, then Login
8. Start adding companies!

## Database Tables
- `users` - id, full_name, email, password
- `companies` - id, company_name, industry, email, phone, location, county, description
- `contacts` - id, company_id, full_name, position, email, phone
- `branches` - id, company_id, town, address, phone

## Author
Sally Ndosh - companies-directory