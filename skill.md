# System Architecture - Real Estate Website (Sales & Rental)

## 🏗️ Architecture Overview
The system is built based on **Domain-Driven Design (DDD)** and a **Microservices-ready Monolith** architecture, ensuring high scalability, maintainability, and clean separation of concerns.

### Core Layers (Strict DDD)
1.  **Domain Layer**: Contains the business logic, entities (Models), and repository interfaces. It is independent of external frameworks.
2.  **Application Layer**: Orchestrates the business logic, handling DTOs, Services, and Events.
3.  **Infrastructure Layer**: Implements technical details like database persistence (Migrations, Repositories), external API integrations (Pusher, Payments).
4.  **Interfaces Layer**: Handles interaction with the outside world (REST APIs, Webhooks, CLI).

---

## 🛠️ Technology Stack

| Component | Technology | Purpose |
| :--- | :--- | :--- |
| **Backend** | Laravel 11 (API Only) | Robust framework for building scalable REST APIs. |
| **Frontend** | Angular 18 | Modern SPA framework for a reactive and dynamic UI. |
| **Database** | MySQL 8.0 | Reliable relational data storage. |
| **Caching/Queue** | Redis | High-speed data caching and background job management. |
| **Authentication** | JWT (Tymon/JWT-Auth) | Stateless authentication for secure API communication. |
| **Real-time** | Pusher / Laravel Reverb | WebSockets for instant notifications (appointments, chats). |
| **Deployment** | Docker & Docker Compose | Containerization for consistent Dev/Staging/Prod environments. |

---

## 🐳 Docker Components
- **PHP-FPM**: Laravel 11 environment.
- **Nginx**: Web server serving both API and Frontend (as reverse proxy).
- **MySQL**: Persistent database storage.
- **Redis**: Caching and Queue processing.
- **Worker**: Dedicated container for background tasks (Email, Notifications).

---

## 📡 Key Features
- **Dynamic Property Listing**: Real-time updates using Pusher.
- **Advanced Search**: Filtering by category, price, location, and amenities.
- **Appointment System**: Seamless communication between buyers and agents.
- **Payment Gateway**: Integration for premium listing spots.
- **Rich Media**: High-quality image management and storage.

---

## 🔒 Security Best Practices
- **Sanitization**: All inputs are validated via Laravel Form Requests.
- **Rate Limiting**: Protection against brute-force and DDoS.
- **CORS**: Securely configured for the Angular domain.
- **Encryption**: Sensitive data (tokens, payments) is encrypted at rest.

---

## 📝 API Documentation Protocol
To maintain a synchronized state between backend development and API documentation, all agents MUST follow these steps:

1.  **Identify API Changes**: Whenever a task involves creating a new endpoint, modifying an existing one, or changing request/response structures.
2.  **Auto-Update [API_DOCS.md](file:///Ubuntu/home/huyp3/backend/HN-HOME/src/API_DOCS.md)**:
    -   Add/Update the endpoint section.
    -   Specify the **Method** and **Endpoint URL**.
    -   Document **Authentication** and **Role** requirements.
    -   Provide a clear **Request Body/Parameters** example (based on `FormRequest` or `DTO`).
    -   Provide a **Response Body** example (based on `JsonResource` or `Controller` response).
    -   Link the API to the relevant **Frontend Layout/Page** (from `frontend_structure.md`).
3.  **Consistency Check**: Ensure the documented structure matches the PHP code exactly (e.g., matching field names, types, and validation rules).
