
# FSD-024 - PHP Configuration and Request Handling

## Project Overview
This project demonstrates centralised PHP application configuration and basic request handling.

## Objectives
- Store application settings centrally.
- Read database settings from environment variables.
- Handle application routes using a front controller.
- Return correct HTTP status codes.
- Handle missing configuration safely.

## Project Structure

- index.php - Main request handler.
- config/app.php - Application configuration.
- public/.htaccess - Apache URL rewrite rules.

## Available Routes

| Route | Description | Status |
|---|---|---|
| / | Home page | 200 |
| /health | Application health | 200 |
| /services | Service list | 200 |
| Unknown route | Not found | 404 |

## Configuration
The application reads DB_HOST, DB_NAME, DB_USER and DB_PASS from environment variables.

Do not store real database passwords in public repositories.

## Error Handling
- Missing configuration returns HTTP 500.
- Unknown routes return HTTP 404.
- Valid routes return HTTP 200.

## Technology
- PHP 8+
- Apache
- Environment variables

## Author
Full Stack Development Student
