# CRM System

This is a robust **Customer Relationship Management (CRM) system** built with Laravel, designed to manage Leads, Persons (Contacts), Activities, and Sales Pipelines. It supports multi-user access with role-based permissions using **Spatie Permissions**.

---

## 📌 Table of Contents
- [Features](#features)
- [Architecture](#architecture)
- [Database Structure](#database-structure)
- [Entities & Relationships](#entities--relationships)
- [Polymorphic Activities](#polymorphic-activities)
- [Contact Management](#contact-management)
- [Users, Roles & Permissions](#users-roles--permissions)
- [APIs](#apis)
- [Caching Strategy](#caching-strategy)
- [Setup](#setup)
- [Future Enhancements](#future-enhancements)

---

## ✨ Features
- **Person Management**: Multi-contact support (multiple emails/phones) for each person.
- **Lead Tracking**: Manage sources, types, stages, and sales owners.
- **Sales Pipelines**: Customizable pipelines with multiple stages.
- **Task & Activity Tracking**: Manage calls, meetings, and emails using **Polymorphic Relationships**.
- **Role-Based Access Control (RBAC)**:
  - **Admin**: Full system access.
  - **Sales Owner**: Restricted access to owned Leads, Persons, and Activities.
- **Scalable Architecture**: Clean code following the Service Layer pattern.

---

## 🏗 Architecture
The system follows the **Laravel Service Layer architecture**:
`Controllers → Services → Models → Database`

- **Controllers**: Handle HTTP requests and responses.
- **Services**: Contain the core business logic.
- **Models**: Represent database tables and relationships.
- **Policies**: Handle granular authorization.
- **Spatie Permissions**: Manage roles and permissions dynamically.

---

## 🗄 Database Structure
The main tables include:
- `users`: System users (Admin, Sales Owner).
- `persons`: External contacts.
- `person_emails` & `person_phones`: Storing multiple contact methods.
- `leads`: Sales opportunities.
- `lead_sources` & `lead_types`: Metadata management.
- `pipelines` & `stages`: Sales process tracking.
- `activities` & `activity_types`: Task management.

---

## 🔗 Entities & Relationships

### 👤 Users
- Can hold roles (Admin/Sales Owner) via Spatie.
- Create and assign Activities.
- Own Persons and Leads.

### 👥 Persons
- Linked to a **Sales Owner** (`sales_owner_id`).
- Supports multiple emails and phones via separate tables for better normalization.
- Linked to multiple Activities and Leads.

### 📈 Leads
- Linked to a Person, Sales Owner, Pipeline, and Stage.
- **Management Tables**: Lead Sources and Lead Types allow Admins to perform CRUD operations on metadata without changing code.

---

## 🔄 Polymorphic Activities
Activities are designed with **Polymorphic Relations**, allowing them to be attached to different entities:
- `activitable_id`: ID of the related entity (Lead or Person).
- `activitable_type`: Class name of the related entity (`Lead` or `Person`).

**Status tracked**: `Pending`, `Completed`, or `Cancelled`.


## Pipelines & Stages:
  - Each lead assigned to stage in a pipeline

## Management Tables:
  - Lead Sources, Lead Types, Activity Types
  - Cached using Redis
  - CRUD managed via admin

---

## 🔐 Users, Roles & Permissions
Implemented via **Spatie Permissions**. No hardcoded roles in the `users` table.
  - Admin → Full access
  - Sales Owner → Read only for types/tables, own Leads, Persons, Activities
vv- Policies implemented for sensitive actions:
  - LeadType, LeadSource, ActivityType, Person, Activity , lead 


**Example Policy Logic:**
```php
public function view(User $user, Activity $activity): bool
{
    return $user->hasRole('Admin') || $activity->user_id === $user->id;
}

## ⚡ Caching Strategy
To improve performance, management tables that rarely change (lead_sources, lead_types, activity_types) are cached using Redis.
Automated Invalidation: Laravel Observers are used to clear or update the cache immediately when data in these tables is updated or deleted.

### Activity Reminders

The system sends automated reminder emails for upcoming activities.

- Reminders are sent 30 minutes before the activity start time
- Only Pending activities are considered
- Each reminder is sent once using tracking fields
- Implemented using Laravel Scheduler & Command

## Telescope 

 The Telescope tool was used to manage and track requests during caching, as well as for Redis, tasks, email, and notifications. 

## APIs

- List main endpoints with method and purpose, for example:

### Activity
- GET `/activities` → List all activities
- GET `/activities/{id}` → Show activity details
- POST `/activities` → Create activity
- PUT `/activities/{id}` → Update activity
- DELETE `/activities/{id}` → Delete activity

### Person
- GET `/persons` → List persons
- GET `/persons/{id}` → Person details

### Lead
- GET `/leads` → List leads
- GET `/leads/{id}` → Lead details

and api to leadtype , leadsource , activitytype 
- Mention authorization and unified response format.

---

## Notifications

- Explain notification system:
  - Activity creation / update sends email
  - Anonymous Notifiable used for Persons
  - Reminder sent flag prevents duplicates

---

## Project Setup Instructions ##

1. Extract the Project

2. Unzip the project folder and place it inside your web server directory (e.g., /xampp/htdocs).

3. Create Database

4. Open phpMyAdmin.

5. Create a new database named crm.

6. Import Database File

7. Import the provided SQL file (database.sql or similar) into the crm database.

8. Configure Environment
Copy .env.example to .env
Update database settings in .env:

DB_DATABASE=crm
DB_USERNAME=root
DB_PASSWORD=


9. Install Dependencies

In the project root, run:

10. composer install

11. Run Migrations and Seeders

Run Laravel migrations and seeders to setup tables and initial data:

php artisan migrate --seed


12. Run Queue Worker

13. Start the queue worker to process notifications and jobs:

php artisan queue:work


14. Serve the Application

Start the local development server:

php artisan serve


15. Access the Application

Open your browser and navigate to http://localhost:8000


🔮 Future Enhancements
Add Deals & Companies as additional polymorphic entities.
Implement a Customer Portal for external contacts.
Advanced Reporting & Analytics dashboards.
SMS notifications for upcoming activities.

The "person" must have a role in the system, but from what I've seen in CRM projects, they don't have any direct connection to the user table.  Therefore, it's likely that in the future there will be a dedicated section for persons and leads to view their activities and associated leads.  Currently, the person only receives an email notification about the activity.

