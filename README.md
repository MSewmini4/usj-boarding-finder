# Admin-Verified Boarding House Finder for USJ Students

A web application that helps USJ students find boarding places checked by an administrator.

## Technologies
PHP 8.1+, MySQL, Bootstrap 5, JavaScript

## Features
- Register, login and logout with hashed passwords
- Three roles: student, owner, admin
- Add, view, edit and delete boarding listings
- Admin verification before a listing is public
- Search, filter and sort
- Inquiries and owner replies

## Setup (XAMPP)
1. Clone the repository into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin and import `database.sql`.
4. Open http://localhost/usj-boarding-finder/
5. Register an account, then run this with your email, and log in again:
   `UPDATE usj_boarding_new.users SET role='admin' WHERE email='you@example.com';`

## How to use
| Role | Steps |
|---|---|
| Owner | Open "My listings", add a boarding, wait for approval |
| Admin | Open "Verify listings", approve or reject |
| Student | Search, then send an inquiry |

## Project structure
- `api/` backend endpoints
- `assets/` styles and scripts
- `config/` database connection
- `includes/` shared header and footer

## Team
| Member | Responsibility |
|---|---|
| AS20250474 - M.G.M.Sewmini | Database, authentication, layout |
| AS20250442 - K.P.S.Dilsi   | Listings and search |
| AS20250485 - N.N.Abeydeera | Inquiries and admin verification |
