# TokoKita Workspace Customization Rules

This file is automatically loaded by the Antigravity assistant for the TokoKita project workspace. It incorporates the Laravel Conventions and Documentation Standards defined in the `.agent/rules/` directory.

---

## 1. Laravel 10 Conventions

- **Naming**:
  - Controllers: PascalCase + `Controller` suffix.
  - Models: Singular PascalCase.
  - Form Requests: PascalCase + `Request` suffix.
  - Migrations: snake_case table creation format.
  - Blade views: lowercase kebab-case.
- **Architecture**:
  - Controllers only handle HTTP request routing and delegation.
  - Logics & third-party APIs (RajaOngkir, Midtrans) are located in `app/Services/`.
  - Use `app/Http/Requests/` Form Request classes for validation; do not use inline validation in controllers.
- **Security & DB**:
  - Prevent SQL Injection, CSRF, and XSS.
  - Use Bcrypt (`Hash::make()`) for password hashing.
  - Prevent race conditions on inventory mutations using `DB::transaction()` and row locks (`lockForUpdate()`).
  - Prevent N+1 queries by eager loading relations (`with()`).

---

## 2. Documentation & Git Standards

- **Code Comments**:
  - Use descriptive PHPDoc Docblocks for every Class, Service, and Method (parameter types, returns, exceptions).
  - Use inline comments explaining "why" rather than "what".
- **UML Diagrams**: Keep `docs/uml/` diagrams (Use Case, Activity, Sequence, Class) updated using PlantUML format.
- **Git Commits**: Adhere to Conventional Commits:
  - `feat(<scope>): <description>` - New features.
  - `fix(<scope>): <description>` - Bug fixes.
  - `docs(<scope>): <description>` - Documentation updates.
  - `style(<scope>): <description>` - Formatting.
  - `refactor(<scope>): <description>` - Code refactoring.
  - `test(<scope>): <description>` - Unit/Feature tests.
  - `chore(<scope>): <description>` - Dependencies/configuration.
