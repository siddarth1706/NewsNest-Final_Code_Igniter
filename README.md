# NewsNest (CodeIgniter 4)

**Student Name:** H Siddarth Raju  
**Register Number:** 24UG00353  

## About the Project

NewsNest is a simple news website built with the CodeIgniter 4 PHP framework and MySQL. It follows the MVC (Model-View-Controller) pattern so readers can view the latest headlines and full articles, users can register and log in, and an admin can log in to add, edit, or delete news stories.

## Technologies Used

- **CodeIgniter 4 (PHP):** Handles routing, controllers, models, form validation, and user sessions.
- **HTML:** Displays the news pages, forms, and links cleanly.
- **MySQL:** Stores articles, users, and admin accounts in the `newsnest_db` database.

## Project Structure

- `app/Config/Database.php` - Connects CodeIgniter 4 to the MySQL database (`newsnest_db`).
- `app/Config/Routes.php` - Maps website URLs to the News, Auth, and User controllers.
- `app/Models/ArticleModel.php` - Interacts with the `articles` table.
- `app/Models/AdminModel.php` - Interacts with the `admins` table.
- `app/Models/UserModel.php` - Interacts with the `users` table.
- `app/Controllers/News.php` - Handles listing, reading, creating, editing, and deleting news articles.
- `app/Controllers/Auth.php` - Handles admin login and logout.
- `app/Controllers/User.php` - Handles user registration, login, and logout.
- `app/Views/news/` - Contains the views for news headlines (`index.php`), full story (`show.php`), adding (`create.php`), editing (`edit.php`), and deleting (`delete.php`).
- `app/Views/auth/login.php` - The admin login page.
- `app/Views/user/` - Contains the user login (`login.php`) and registration (`register.php`) pages.

## How to Run the Project

1. Start **Apache** and **MySQL** in the **XAMPP Control Panel**.
2. Make sure the `newsnest_db` database (with the `articles`, `admins`, and `users` tables) is set up in MySQL (`http://localhost/phpmyadmin/`).
3. Open a terminal inside `C:\xampp\htdocs\MyCodeIgniter` and start the CodeIgniter development server:
   ```powershell
   php spark serve
   ```
4. Open `http://localhost:8080/` in your browser (or `http://localhost/MyCodeIgniter/public/` through Apache).
