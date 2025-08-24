# Sprode Software Engineer Application

This is a full-stack web application built with **Laravel 10/11** (backend) and **ReactJS 18** (frontend). It uses **RESTful APIs** for communication, and the project is containerized with **Docker**.

---

## Table of Contents

- [Project Structure](#project-structure)
- [Requirements](#requirements)
- [Setup](#setup)
- [Running the Application](#running-the-application)
- [Authentication](#authentication)
- [Modules](#modules)
- [Database](#database)
- [Testing](#testing)
- [License](#license)

---

## Project Structure


---

## Requirements

- Docker & Docker Compose
- Node.js (if running frontend locally without Docker)
- Composer (if running backend locally without Docker)
- PHP 8+
- MySQL (configured via Docker)

---

## Setup

1. Clone the repository:

```bash
git clone <your-repo-url>
cd "Sprode Software Engineer Application"

docker-compose up -d --build

(Optional) Install dependencies manually if running locally:

Backend:
  cd backend
  composer install
  cp .env.example .env
  php artisan key:generate
  php artisan migrate --seed


Frontend:
  cd frontend
  npm install
  npm start


Running the Application

After running docker-compose up -d, the services should be accessible as:

Frontend: http://localhost:3000 || http://localhost:3001

Backend API: http://localhost:8000 (or according to your Nginx config)

