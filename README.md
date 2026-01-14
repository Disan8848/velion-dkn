# Velion DKN - Knowledge Management System

**Author:** Disan Basnet  
**Copyright:** © 2024 Disan Basnet

## About

This is a Laravel-based Knowledge Management System (DKN) that helps organizations manage, review, and publish knowledge items efficiently.

## Features

- Knowledge item creation and management
- Role-based access control (Consultant, Knowledge Champion, Governance Council, Admin)
- Workflow management (Draft → Pending Review → Published/Rejected → Archived)
- Version control for knowledge items
- Audit logging
- Tag management
- Project and client association
- Recommendation feedback system

## Technology Stack

- **Framework:** Laravel
- **Database:** MySQL/PostgreSQL
- **Frontend:** Blade Templates, JavaScript

## Installation

1. Clone the repository
2. Install dependencies: `composer install` and `npm install`
3. Copy `.env.example` to `.env` and configure your database
4. Run migrations: `php artisan migrate`
5. Seed the database: `php artisan db:seed`
6. Start the server: `php artisan serve`

## Project Structure

- `app/Models/KnowledgeItemDB.php` - Main knowledge item model
- `app/Http/Controllers/KnowledgeItemController.php` - Knowledge item CRUD operations
- `app/Http/Controllers/KnowledgeItemWorkflowController.php` - Workflow management
- `app/Policies/KnowledgeItemPolicy.php` - Authorization policies

## License

This code is proprietary and confidential.  
Unauthorized copying, modification, or distribution is strictly prohibited.

© 2024 Disan Basnet. All rights reserved.
