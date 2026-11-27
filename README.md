
# 🎓 Academic Hub

**Academic Hub** is a role-based academic management web application developed using **PHP and Laravel**. It provides a centralized platform for students, faculty members, and administrators to manage academic activities, monitor progress, share resources, and improve academic communication.

---

## 🎥 Project Demonstration

▶️ **Watch the Full Application Demo:** [Click Here to Watch]([YOUR_DEMO_VIDEO_LINK](https://drive.google.com/file/d/12Z1AETE4rblE-5_1CdBXO49MmK_d3m2i/view?usp=sharing))

---

## 🚀 Key Features

Academic Hub provides three different user roles, each with dedicated dashboards and functionalities.

### 👨‍🎓 1. Student Portal

The Student Portal helps students manage their academic activities and monitor their academic performance.

**Features:**

- **Dashboard:** View academic overview, CGPA, total courses, and current semester.
- **My Courses:** View enrolled courses, course details, and academic progress.
- **CGPA Tracker:** Monitor academic performance and calculate the required GPA to achieve a target CGPA.
- **Rate Faculty:** Submit ratings and feedback for faculty members.
- **Resources:** Access academic materials and upload documents to Google Drive.
- **Profile:** Manage personal account information.
- **Dark Mode:** Switch between light and dark themes.

### 👨‍🏫 2. Faculty Portal

The Faculty Portal allows faculty members to manage their teaching activities and interact with student feedback.

**Features:**

- **Dashboard:** View total reviews, average ratings, assigned courses, and students.
- **My Classes:** View assigned courses and course information.
- **Reviews:** View ratings and feedback submitted by students.
- **Upload Materials:** Upload lecture notes, assignments, and other academic materials.
- **Profile:** Manage faculty profile information.
- **Settings:** Customize account preferences.

### 🛡️ 3. Admin Portal

The Admin Portal provides administrative control over users, faculty members, course assignments, and platform activities.

**Features:**

- **Dashboard:** View total users, students, faculty members, and pending reviews.
- **Assign Teachers:** Assign faculty members to courses based on departments.
- **Students Management:** Manage student records.
- **Faculty Management:** Manage faculty information.
- **Faculty Reviews:** Monitor and oversee faculty reviews.
- **Profile:** Manage administrator information.
- **Settings:** Configure account preferences.

---

## ⚙️ How Academic Hub Works

The application follows a role-based access control system.

1. **Registration:** Users create an account by providing their required information and selecting their role.
2. **Authentication:** Users log in securely using their registered credentials.
3. **Role-Based Dashboard:** After login, users are redirected to their respective dashboards based on their assigned roles.
4. **Academic Management:** Students manage courses, track CGPA, rate faculty, and access resources.
5. **Faculty Activities:** Faculty members manage assigned courses, review student feedback, and upload academic materials.
6. **Administration:** Admins manage students, faculty members, course assignments, and reviews.
7. **Resource Sharing:** Students and faculty can access relevant academic resources through the platform's resource functionality.

---

## 🛠️ Technology Stack

| Technology | Purpose |
|---|---|
| PHP | Backend programming |
| Laravel | Backend framework |
| MySQL | Database management |
| HTML5 | Webpage structure |
| CSS3 | Styling and layout |
| JavaScript | Frontend interactivity |
| Google Drive API | Document upload integration |

---

## 💻 Installation and Setup

Follow these steps to run Academic Hub on your local machine.

### Prerequisites

- PHP
- Composer
- MySQL
- Node.js and NPM (if required by frontend dependencies)

### Step 1: Clone the Repository

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
```

### Step 2: Navigate to the Project Directory

```bash
cd YOUR_PROJECT_FOLDER
```

### Step 3: Install Dependencies

```bash
composer install
```

### Step 4: Configure Environment

Copy `.env.example` and rename the copy to `.env`.

Configure your database credentials and other required environment variables.

### Step 5: Generate Application Key

```bash
php artisan key:generate
```

### Step 6: Run Database Migrations

```bash
php artisan migrate
```

If database seeders are available and required:

```bash
php artisan db:seed
```

### Step 7: Start the Laravel Development Server

```bash
php artisan serve
```

### Step 8: Open the Application

Visit:

```text
http://127.0.0.1:8000
```

---

## 📂 Project Structure

```text
Academic-Hub/
│
├── app/
│   ├── Http/
│   ├── Models/
│   └── Providers/
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── public/
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
│   └── web.php
│
├── storage/
│
├── tests/
│
├── .env.example
├── artisan
├── composer.json
└── README.md
```

---

## 🌟 Project Highlights

- Three dedicated user roles: Student, Faculty, and Admin.
- Role-based dashboards and access.
- Academic performance monitoring and CGPA calculation.
- Faculty rating and feedback system.
- Course assignment and management.
- Academic resource sharing.
- Google Drive document upload integration.
- Responsive interface with dark mode support.

---

## 👨‍💻 Developer

**Project Name:** Academic Hub

**Project Type:** Academic Management Web Application

**Framework:** Laravel

**Language:** PHP

---

## 📌 Important Notes

- Configure the `.env` file before running the application.
- Never upload passwords, API keys, or sensitive credentials to GitHub.
- Use appropriate test accounts when demonstrating the application.
- Google Drive integration requires valid credentials and configuration.

---

⭐ **If you find this project useful, consider giving the repository a star!**
