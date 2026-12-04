# TFA5 - Laravel POS Foundations 
 
A four-page Laravel Point-of-Sale (POS) starter application built with routes, controllers, Blade views, and static PHP array data sources. 
 
## Pages 
- `/` - Home page (`PageController@home`) 
- `/about` - About page (`PageController@about`) 
- `/customers` - Customer accounts table from a static array (`CustomerController@index`) 
- `/users` - User accounts table from a static array (`UserController@index`) 
 
## Local Setup in XAMPP 
1. Open Command Prompt in `C:\xampp\htdocs\TFA5` and ensure `.env` is configured (`php artisan key:generate` if needed). 
2. Ensure `database/database.sqlite` exists and run `php artisan migrate`. 
3. Start the server with `php artisan serve` and visit `http://127.0.0.1:8000`. 
