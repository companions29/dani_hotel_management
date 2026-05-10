Download/Clone the Project:
Place the project folder inside your XAMPP directory:
C:\xampp\htdocs\hotel-management\

Start XAMPP Services:
Open the XAMPP Control Panel and start both Apache and MySQL.

Database Configuration:

Open your browser and go to http://localhost/phpmyadmin/.

Create a new database (dani_hotel_db).

Click Import and select the .sql file located in the project's /database folder.

Ensure your config.php or database.php file matches your MySQL credentials (usually root with no password).

Run the Application:
Navigate to the following URL in your browser:
http://localhost/hotel-management/

📂 Key Features
Room Management: Add, edit, and categorize rooms (Deluxe, Suite, etc.).

Booking System: Real-time availability check and reservation handling.

Guest Records: Maintain a database of guest contact information and history.

Billing: Automatic generation of invoices based on stay duration and room rates.

Admin Dashboard: Overview of total bookings, revenue, and occupancy rates.

🖥 Tech Stack
Backend: PHP

Database: MySQL

Frontend: HTML5, CSS3, JavaScript (Bootstrap for styling)

Server: XAMPP (Apache)
