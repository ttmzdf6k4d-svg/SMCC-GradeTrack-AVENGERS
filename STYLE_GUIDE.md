
# SMCC GradeTrack – Team Style Guide

## 1. Purpose

This style guide establishes consistent coding standards and practices for all developers working on SMCC GradeTrack. All team members must follow these guidelines to maintain readable, organized, and maintainable code.

## 2. Programming Languages and Versions

| Technology | Version / Standard |
|---|---|
| PHP | 8.3 |
| Laravel | 12 |
| HTML | HTML5 |
| CSS | CSS3 |
| JavaScript | ES6+ |
| Database | MySQL |
| Frontend Framework | Bootstrap 5 |

## 3. Naming Conventions

All developers must use consistent naming conventions.

| Element | Convention | Example |
|---|---|---|
| Classes | PascalCase | `AcademicYear` |
| Controllers | PascalCase with Controller suffix | `UserController` |
| Methods | camelCase | `storeUser()` |
| Variables | camelCase | `$academicYear` |
| Database tables | snake_case, plural | `academic_years` |
| Database columns | snake_case | `start_date` |
| Blade files | lowercase with descriptive names | `index.blade.php` |
| Routes | lowercase with hyphens | `/school-years` |

## 4. Code Formatting

### PHP

- Follow PSR-12 coding standards.
- Use four spaces for indentation.
- Place opening braces of classes and methods on a new line.
- Use meaningful variable and method names.
- Keep methods focused on a single responsibility.

### HTML and Blade

- Use proper HTML5 structure.
- Indent nested elements consistently.
- Use descriptive class names.
- Keep Blade templates organized and readable.

### CSS

- Use consistent indentation.
- Use descriptive class names.
- Avoid unnecessary duplicate styles.
- Reuse the project's established color variables and design styles.

### JavaScript

- Use `const` by default and `let` when reassignment is needed.
- Use camelCase for variables and functions.
- Avoid unnecessary global variables.

## 5. Project Structure

Follow Laravel's MVC architecture.

| Directory | Responsibility |
|---|---|
| `app/Models/` | Database models and relationships |
| `app/Http/Controllers/` | Application logic and request handling |
| `app/Http/Middleware/` | Authentication and access control |
| `database/migrations/` | Database structure and changes |
| `database/seeders/` | Initial and sample database records |
| `resources/views/` | Blade templates and user interfaces |
| `routes/` | Application route definitions |
| `public/` | Public assets such as images and compiled files |

Developers must place files in the appropriate directory instead of placing unrelated code in one file.

## 6. Error Handling

- Validate user input before saving data.
- Use Laravel validation rules.
- Display clear and understandable error messages.
- Handle unauthorized access using authentication and role-based middleware.
- Use Laravel exceptions and appropriate HTTP responses when necessary.
- Never expose passwords, database credentials, or sensitive information in error messages.

## 7. Comments and Documentation

- Write comments when the purpose of complex code is not immediately clear.
- Use PHPDoc for public classes and methods where appropriate.
- Keep comments short, accurate, and meaningful.
- Update documentation when application behavior or functionality changes.

Example:

```php
/**
 * Create a new academic year record.
 *
 * @param \Illuminate\Http\Request $request
 * @return \Illuminate\Http\RedirectResponse
 */
public function store(Request $request)
{
    // Validate and save the academic year.
}
```

## 8. Database Guidelines

- Use descriptive table and column names.
- Use Laravel migrations for database structure changes.
- Avoid manually changing database structures without documenting the changes.
- Define appropriate foreign keys and relationships.
- Never commit database passwords or private credentials.

## 9. User Interface Guidelines

- Maintain the SMCC GradeTrack visual identity.
- Use the established project colors:
  - Navy: `#17105d`
  - Yellow: `#f5e900`
  - Green: `#79b92d`
  - Sky Blue: `#91d5e8`
- Keep pages consistent, responsive, and easy to navigate.
- Use clear labels and validation messages.

## 10. General Development Rules

- Follow the project's agreed coding standards.
- Avoid unnecessary duplicate code.
- Test changes before submitting them.
- Keep commits focused on related changes.
- Request peer review before merging feature branches into `main`.
- Do not commit `.env`, passwords, or other sensitive files.
