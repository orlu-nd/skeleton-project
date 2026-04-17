# Skeleton project - Setup Guide

## Step 1: Prerequisites

- PHP 8.2 or higher installed on your system
- Composer installed globally
- A REST client (Postman, Insomnia, or cURL)
- Symfony CLI installed

## Step 2: Environment Setup

Copy the example environment file:

    cp .env.example .env

## Step 3: Install Dependencies

Navigate to the project directory and run:

    composer install

## Step 4: Clear Cache

    symfony console cache:clear

## Step 5: Set Up the Database

The project uses SQLite, so no external database server is required.

Run the migrations to create the database schema:

    symfony console doctrine:migrations:migrate

If prompted, confirm with `yes`.

## Step 6: Start the Symfony Server

    symfony server:start

The server will start on `http://127.0.0.1:8000` by default.

## Step 7: Verify the Server is Running

Open your browser and navigate to:

    http://127.0.0.1:8000/

You should see the **"Welcome to Symfony 8"** page.

## Step 8: Test the API

Using Postman (or your preferred REST client), make a request to:

**GET all claims:**

    GET http://127.0.0.1:8000/api/claims

Expected response (empty collection initially):

    {
        "member": [],
        "totalItems": 0
    }

**POST a new claim:**

    POST http://127.0.0.1:8000/api/claims
    Content-Type: application/json

    {
        "summary": "Test claim description"
    }

**GET a specific claim:**

    GET http://127.0.0.1:8000/api/claims/{id}

---

## Useful Commands

| Command | Description |
|---------|-------------|
| `symfony server:start` | Start the development server |
| `symfony server:stop` | Stop the development server |
| `symfony console cache:clear` | Clear the application cache |
| `symfony console doctrine:migrations:migrate` | Run database migrations |
| `symfony console messenger:consume async` | Process async messages (you'll need this later!) |

---

## Troubleshooting

**Port already in use:**

If port 8000 is already in use, specify a different port:

    symfony server:start --port=8080

**Permission issues with SQLite:**

Ensure the `var/` directory is writable:

    chmod -R 777 var/

**Cache issues:**

If you encounter strange errors, try clearing the cache:

    symfony console cache:clear
    rm -rf var/cache/*

---

## Your Assignment

The detailed assignment description has been sent to you via email.

Good luck! 🚀