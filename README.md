# StudentVault – PHP CRUD Application

StudentVault is a simple PHP web application that manages a list of students.
The project demonstrates basic CRUD operations and runs inside a Docker container.

---

## Technologies Used
- PHP 8.2
- Apache
- Docker
- HTML & CSS

---

## Project Structure
StudentVault-PHP/
├── src/
│ ├── index.php # Display students list
│ ├── add.php # Add new student
│ ├── edit.php # Edit student data
│ ├── delete.php # Delete student
│ └── db.php # Database connection
├── docs/
│ ├── screenshots/ # Project screenshots
│ └── notes.md # Additional notes
├── Dockerfile # Docker configuration
├── README.md # Project documentation
└── .gitignore

## How to Run the Project
1.Make sure Docker is installed on your system.

2.Build the Docker image by running the following command:
docker build -t studentvault-php .

3.Run the Docker container using this command:
docker run -p 8080:80 studentvault-php

4.Open your browser and visit:
http://localhost:8080

Notes
This project was created for educational purposes to demonstrate basic PHP CRUD
operations and Docker usage.

