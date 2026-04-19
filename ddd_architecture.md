# Strict DDD Architecture Design - Real Estate E-commerce

This document outlines the strict 4-layer structure for the Laravel 11 Backend.

## 📁 1. Project Directory Structure

```text
src/
├── Domain/                      # Core Business Logic (Framework-independent)
│   ├── Property/
│   │   ├── Entities/            # Domain Entities (Property, Image)
│   │   ├── ValueObjects/        # Immutable objects (Price, Address)
│   │   ├── Events/              # Domain Events (PropertyPublished)
│   │   ├── Services/            # Pure domain logic
│   │   └── Repositories/        # Interfaces for data access
│   └── Shared/                  # Shared Value Objects or Domain logic
│
├── Application/                 # Use Cases & Orchestration
│   ├── Property/
│   │   ├── Actions/             # Single responsibility actions (Command Handlers)
│   │   ├── DTOs/                # Data Transfer Objects
│   │   └── Mappers/             # Convert Infrastructure models to Domain Entities
│   └── Shared/
│
├── Infrastructure/              # Technical Implementation
│   ├── Persistence/
│   │   ├── Eloquent/            # Eloquent Models & DB-specific code
│   │   ├── Migrations/          # Database Schema
│   │   └── Repositories/        # Concrete implementation of Domain Repositories
│   ├── Services/                # Pusher, VNPay, Mailer implementations
│   └── Shared/
│
└── Interfaces/                  # Entry Points (API, Console, etc.)
    └── Http/
        ├── Controllers/         # Receive and respond to HTTP requests
        ├── Requests/            # Data validation (FormRequests)
        └── Resources/           # API Transformers (Data formatting)
```

---

## 🏛️ 2. Principles of Each Layer

### Domain Layer (The "Heart")
- **Rule**: Pure PHP. NO `Illuminate\Http\Request`, NO Eloquent models, NO Laravel Helpers.
- **Responsibility**: Business rules that don't change whether used for API, CLI, or other clients.

### Application Layer (The "Orchestrator")
- **Rule**: Coordinates between Domain and Infrastructure.
- **Responsibility**: Fetches entities from repositories, calls domain logic, and triggers side effects (Mail, Notifications).

### Infrastructure Layer (The "Implementation")
- **Rule**: Contains technical details (DB, Disk, API Clients).
- **Responsibility**: Persistence and external integrations.

### Interfaces Layer (The "Entry Point")
- **Rule**: Handles technical communication (HTTP, Console).
- **Responsibility**: Translates technical requests into Application-level DTOs.

---

## ✅ 3. Domain Aggregates
- **Property (Aggregate Root)**: Managing property information, associated media, and reviews.
- **Booking**: Handling the lifecycle of an appointment.
- **User**: Managing Identity and Access Control.
