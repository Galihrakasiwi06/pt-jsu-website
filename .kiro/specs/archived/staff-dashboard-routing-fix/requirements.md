# Requirements Document

## Introduction

Sistem saat ini memiliki masalah dimana ketika staff login, mereka diarahkan ke dashboard admin alih-alih dashboard staff yang seharusnya. Masalah ini terjadi karena ada konflik dalam routing atau middleware yang tidak mengarahkan user dengan role 'staff' ke dashboard yang tepat.

## Glossary

-   **Staff_User**: User dengan role 'staff' yang seharusnya mengakses dashboard staff
-   **Admin_User**: User dengan role 'admin' atau 'super_admin' yang mengakses dashboard admin
-   **Authentication_System**: Sistem yang menangani login dan redirect berdasarkan role
-   **Dashboard_Router**: Komponen yang menentukan dashboard mana yang harus ditampilkan berdasarkan role user

## Requirements

### Requirement 1

**User Story:** As a staff member, I want to be redirected to the staff dashboard after login, so that I can access staff-specific features and not see admin features.

#### Acceptance Criteria

1. WHEN a user with role 'staff' logs in successfully, THE Authentication_System SHALL redirect them to the staff dashboard route
2. WHEN a staff user accesses the staff dashboard, THE Dashboard_Router SHALL display the staff dashboard view with staff-specific navigation and content
3. WHEN a staff user tries to access admin routes, THE Authentication_System SHALL prevent access and redirect to appropriate staff routes
4. WHEN the staff dashboard loads, THE Dashboard_Router SHALL show staff-specific data including their reports, notifications, and stock information
5. WHEN a staff user logs out, THE Authentication_System SHALL redirect them to the login page

### Requirement 2

**User Story:** As an admin, I want to maintain access to the admin dashboard, so that the fix for staff routing doesn't affect admin functionality.

#### Acceptance Criteria

1. WHEN a user with role 'admin' or 'super_admin' logs in successfully, THE Authentication_System SHALL redirect them to the admin dashboard route
2. WHEN an admin user accesses the admin dashboard, THE Dashboard_Router SHALL display the admin dashboard view with admin-specific navigation and content
3. WHEN an admin user accesses staff routes, THE Authentication_System SHALL allow access since admins have higher privileges
4. WHEN the admin dashboard loads, THE Dashboard_Router SHALL show admin-specific data including all reports, analytics, and management features

### Requirement 3

**User Story:** As a system administrator, I want proper role-based access control, so that users only see features appropriate to their role.

#### Acceptance Criteria

1. WHEN the system checks user permissions, THE Authentication_System SHALL verify the user's role matches the required access level
2. WHEN a user tries to access a route, THE Dashboard_Router SHALL validate their role before allowing access
3. WHEN role validation fails, THE Authentication_System SHALL redirect to the appropriate login page with an error message
4. WHEN middleware processes requests, THE Authentication_System SHALL ensure consistent role checking across all protected routes
