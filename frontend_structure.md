# Angular 18 Folder Structure - Real Estate Frontend

This structure follows Angular best practices, strictly separating core logic, features, and shared components.

```text
src/
├── app/
│   ├── core/                    # Singleton services, guards, interceptors
│   │   ├── auth/                # Auth logic (JWT handling)
│   │   ├── guards/              # AuthGuard, RoleGuard
│   │   ├── interceptors/        # JwtInterceptor, ErrorInterceptor
│   │   └── services/            # ApiService, TokenService
│   │
│   ├── features/                # Business logic modules (Lazy loaded)
│   │   ├── auth/                # Auth Module
│   │   │   ├── pages/           # Login, Register pages
│   │   │   ├── components/      # Loginform, Registerform
│   │   │   └── auth.module.ts
│   │   │
│   │   ├── property/            # Property Module
│   │   │   ├── pages/           # List, Detail, CreateProperty pages
│   │   │   ├── components/      # PropertyCard, SearchFilters
│   │   │   ├── services/        # PropertyService
│   │   │   └── property.module.ts
│   │   │
│   │   └── user-profile/        # User Dashboard, Profile pages
│   │
│   ├── shared/                  # Resuable components, pipes, directives
│   │   ├── components/          # Navbar, Footer, LoadingSpinner
│   │   ├── pipes/               # CurrencyFormatter, DateAgo
│   │   ├── directives/          # HoverEffect, LazyLoadImage
│   │   └── shared.module.ts
│   │
│   ├── app.component.ts
│   ├── app.routes.ts            # Route definitions
│   └── app.config.ts            # Standalone configuration
│
├── assets/                      # Static assets (images, icons, fonts)
├── environments/                # API Base URL, Pusher Config
└── styles/                      # Global SCSS/CSS
    ├── _variables.scss
    ├── _mixins.scss
    └── main.scss
```

## Key Modules Explanation:

1.  **Auth Module**: Handles registration, login, and password resets. Uses JWT for stateless session management.
2.  **Property Module**: The core of the application. Includes searching, filtering, and viewing property details.
3.  **Shared Module**: Contains any piece of UI or logic that is used in more than two feature modules (e.g., a "Property Card" used in both Search and User Favorites).
4.  **Core Services**: High-level services that manage the application state or provide utility for the whole app (e.g., `PusherService` for real-time notifications).
