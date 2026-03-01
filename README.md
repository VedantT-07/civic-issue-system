# 🏛 Civic Issue Reporting & Resolution System

A web-based Civic Issue Reporting System that allows citizens to report civic problems and department-wise admins to manage and resolve them.

---

## 👥 Project Overview

This system provides:

- Citizen registration and login  
- Complaint submission with department selection  
- Department-wise admin dashboards  
- Status tracking (Pending → In Progress → Resolved)  
- Role-based authentication  
- Secure session management  

---

## 🛠 Tech Stack

- **Frontend:** HTML, CSS, JavaScript  
- **Backend:** PHP  
- **Database:** MySQL  
- **Server:** Apache (XAMPP)  

---

## ✅ Implemented Features

### 👤 User Module

- User registration (password hashing enabled)  
- Secure login using sessions  
- Submit complaints under specific departments  
- Track complaint status  
- Dashboard with complaint statistics  
- Secure logout  

### 🛠 Admin Module

- Separate admin login  
- Department-based complaint filtering  
- Status update functionality  
- Real-time complaint statistics  
- Session protection  
- Secure logout  

### 🔐 Security

- `password_hash()` for storing passwords  
- `password_verify()` for login validation  
- Prepared statements (SQL injection protection)  
- Role-based access control  

---

## ⚙️ Setup Instructions (Local Setup)

### 1. Install XAMPP  
Download and install XAMPP.  
Start Apache and MySQL.

---

### 2. Clone Repository  

Run:

git clone REPOSITORY_URL  

Move the project folder into:

C:\xampp\htdocs\  

---

### 3. Create Database  

Open:

http://localhost/phpmyadmin  

Create a new database named:

civic_system  

---

### 4. Import Database Schema  

Inside phpMyAdmin:

1. Click the `civic_system` database  
2. Click the **Import** tab  
3. Select the file `schema.sql`  
4. Click **Go**  

This will automatically create:
- users table  
- admins table  
- complaints table  
- departments table  

---

### 5. Configure Database Connection  

Open:

config/db.php  

Ensure it contains:

$host = "localhost";  
$user = "root";  
$pass = "";  
$dbname = "civic_system";  

(Default XAMPP credentials)

---

### 6. Test Admin Password Hash Logic

Admin passwords MUST be hashed.

To generate hash:

1. Create temporary file `hash.php`
2. Add:

<?php  
echo password_hash("admin123", PASSWORD_DEFAULT);  
?>

3. Open in browser:
http://localhost/ProjectFolder/hash.php  

4. Copy the generated hash  
5. Insert that hash into the `admins` table  

Example SQL:

UPDATE admins  
SET password = 'PASTE_HASH_HERE'  
WHERE email = 'admin@example.com';  

Delete `hash.php` after use.

---

### 7. Run the Project  

Open in browser:

http://localhost/ProjectFolder/public/login.php  

---

## 📂 Project Structure

config/  
&nbsp;&nbsp;db.php  

database/  
&nbsp;&nbsp;schema.sql  

actions/  
&nbsp;&nbsp;login_action.php  
&nbsp;&nbsp;register_action.php  
&nbsp;&nbsp;submit_complaint.php  
&nbsp;&nbsp;admin_login_action.php  
&nbsp;&nbsp;update_status.php  
&nbsp;&nbsp;logout.php  

public/  
&nbsp;&nbsp;login.php  
&nbsp;&nbsp;register.php  
&nbsp;&nbsp;userdash.php  
&nbsp;&nbsp;admin_login.php  
&nbsp;&nbsp;admindash.php  

---

## 👨‍💻 Git Workflow

- Do NOT push directly to main  
- Create a new branch for features  
- Push branch  
- Create Pull Request for review  

---

## 📌 Notes

- This project runs locally using Apache + MySQL  
- Database must be set up before running  
- Admin passwords must be hashed  
- No AI/ML used (as per mini project requirement)  
