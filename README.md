# IntelliTutor 

Welcome to the IntelliTutor a Student Intelligent Tutoring System (SITS), a web-based learning platform designed to assist students with personalized learning paths and AI-powered support. This project leverages Laravel for the backend, integrates an AI tutor via the OpenRouter API, and provides a user-friendly interface for managing content and tracking progress.

## Features
- **User Authentication**: Secure login for students and teachers with role-based access.
- **Content Management**: Teachers can upload and manage learning materials (text, PDF, images, videos).
- **AI Tutor**: An intelligent chatbot (IntelliTutor) to answer student questions using the OpenRouter API.
- **Progress Tracking**: Record and display student quiz scores (for pre-existing quizzes).
- **Personalized Recommendations**: AI-generated learning path suggestions based on student progress, stored persistently in the database.
- **Theme Toggle**: Switch between light and dark modes for a better user experience.

## Prerequisites
- PHP >= 8.1
- Composer
- Node.js and NPM (for frontend assets)
- MySQL or another supported database
- OpenRouter API Key (for AI functionality)

## Installation

1. Clone the Repository
    ```bash
    git clone https://github.com/OnahEnRich/StudentIntelligentTutor.git
    cd StudentIntelligentTutor

2. Install PHP and Node.js (frontend) dependencies
    ```bash
    composer install
    npm install

3. Configure Environment: Copy the .env.example file to .env and update the following:
    DB_DATABASE, DB_USERNAME, DB_PASSWORD for your database.
    OPENROUTER_API_KEY with your OpenRouter API key (obtainable from OpenRouter).
    Ensure APP_URL matches your local development URL (e.g., http://localhost:8000).
    ```bash
    cp .env.example .env

generate an application key
    ```bash
    php artisan key:generate

4. Set Up the Database: Create a new MySQL database and update the .env file with the credentials. Then, run the migrations to set up the tables
    ```bash
    php artisan migrate

5. Install Storage Link: Link the storage directory for file uploads:
    ```bash
    php artisan storage:link

6. Compile Assets: Compile the CSS and JavaScript assets:
    ```bash
    npm run dev

8. Run the Application: Start the Laravel development server:
    ```bash
    php artisan serve
Visit http://localhost:8000 in your browser. Register a new user or log in with existing credentials.


## Usage

## Teacher Role
Upload Content: Navigate to /content/create, upload files (e.g., PDFs, text, videos), and add a description.
Manage Content: Edit or delete your uploaded content.
View Content: Access content details.

## Student Role
Access Tutor: Use the AI tutor at /tutor to ask questions.
View Recommendations: Check personalized learning paths at /recommendations.
Track Progress: View scores for pre-existing quizzes on content pages and submit answers if quizzes are available.

## Admin Features
No specific admin role is implemented at the moment; teachers have elevated privileges for content management.
