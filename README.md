# Demo API – CRUD Operations using PHP & MySQL

## 📌 Project Overview

This project is a **Demo API built using PHP and MySQL (WAMP Server)** that demonstrates data fetching and manipulation using RESTful HTTP methods.
It implements complete **CRUD operations** with backend logic written in PHP and database management using MySQL.

## 🚀 Features

* Fetch data from MySQL database
* Insert new records
* Update existing records
* Delete records
* REST API using PHP
* Tested using Postman

## 🛠 Technologies Used

* PHP
* MySQL
* WAMP Server
* Apache
* Postman (for API testing)

## 🔁 HTTP Methods Implemented

| Method | Description                 |
| ------ | --------------------------- |
| GET    | Retrieve data from database |
| POST   | Insert new data             |
| PUT    | Update existing data        |
| DELETE | Remove data                 |

## 📂 API Endpoints (Example)

* **GET** /api/get.php – Fetch all records
* **GET** /api/get.php?id=1 – Fetch single record
* **POST** /api/insert.php – Add new record
* **PUT** /api/update.php – Update record
* **DELETE** /api/delete.php?id=1 – Delete record

## ▶ How to Run the Project

1. Install **WAMP Server** and start Apache & MySQL

2. Place project folder inside:

   ```
   C:\wamp64\www\
   ```

3. Import database:

   * Open phpMyAdmin
   * Create a database
   * Import provided `.sql` file

4. Run API using:

   ```
   http://localhost/project-folder/
   ```

5. Test endpoints using **Postman** or browser.

## 📌 Learning Outcome

This project helps in understanding:

* How PHP interacts with MySQL
* How REST APIs work
* Usage of GET, POST, PUT, DELETE methods
* Basic backend development workflow

---

### 👤 Author

Praveen Kumar
