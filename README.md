# 🧩 TaskiFix

TaskiFix is a professional multi-app platform designed for productivity and management.  
It includes two main modules — **To-Do App** and **Marksheet Generator** — both secured with a complete authorization flow.  

---

## 🚀 Features

- 🔐 **Full Authorization System**
  - Users must request access from Admin.
  - Admin can approve or reject access.
  - Only approved users can use the apps.

- ✅ **To-Do App**
  - Create, update, and delete tasks.
  - Manage personal or work-related to-dos easily.

- 🎓 **Marksheet Generator**
  - Add, edit, and view student marks.
  - Auto-grade calculation and printable reports.

- 🧑‍💼 **Role-Based Access**
  - **Admin:** Manage users, approve app access, control modules.
  - **User:** Can access apps only after admin approval.

---

## 🧠 Flow of the Application

1. User logs in.  
2. User sends a request to Admin for app access.  
3. Admin approves or rejects the request.  
4. Approved users can use both apps (To-Do and Marksheet Generator).  
5. Unapproved users cannot access any module.

---

## 🧾 Login Credentials (Demo)

| Role       | Email                 | Password |
|-------------|----------------------|-----------|
| Admin       | admin@gmail.com       | 12345678  |
| Teacher     | teacher@gmail.com     | 12345     |

---

## 🛠️ Tech Stack

- **Frontend:** HTML, CSS, Tailwind CSS, JavaScript  
- **Backend:** PHP  
- **Database:** MySQL  
- **Server:** Apache / XAMPP

---

## ⚙️ Setup Instructions

1. Clone the repository:
   ```bash
   git clone https://github.com/Anurag447/TaskiFix.git
Move project files to your server folder (e.g., htdocs in XAMPP).

Import the SQL file into phpMyAdmin.

Update your conn.php with your local DB credentials.

Start Apache and MySQL servers.

Open in browser:

arduino
Copy code
http://localhost/TaskiFix
📸 Modules Overview
📝 To-Do App
Add, edit, and delete tasks.

Mark tasks as completed or pending.

Clean, responsive UI.

🧮 Marksheet Generator
Generate student marksheets.

Auto-grade calculation.

Print-friendly results.

💡 Future Enhancements
Email notifications on approval/rejection.

Role-based dashboards.

Dark mode theme.

👨‍💻 Developer
Anurag Kumar
GitHub Profile

