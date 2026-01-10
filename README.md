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

# StudentVault – PHP Web Application

StudentVault is a PHP-based web application designed to demonstrate containerized deployment and secure public access using modern DevOps tools.

## Technologies Used
- PHP 8
- Apache Web Server
- Docker
- Cloudflare Tunnel

## Local Deployment Using Docker

### 1. Build the Docker Image
```bash
docker build -t studentvault-php .

### 2. Run the Docker Container
docker run -p 8080:80 studentvault-php

After running the container, the application will be available at:
http://localhost:8080

To expose the local Dockerized application to the internet without using a traditional hosting server or VPS, Cloudflare Tunnel was used.

Run Cloudflare Tunnel : cloudflared tunnel --url http://localhost:8080

This command generates a secure public URL that forwards external traffic to the local application through an encrypted tunnel.

Summary

This setup demonstrates how modern containerization and tunneling technologies can be used to deploy and share web applications efficiently and securely without the need for complex infrastructure.




