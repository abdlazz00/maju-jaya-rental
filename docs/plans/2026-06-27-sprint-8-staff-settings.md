# Sprint 8 — Kelola Staff, Customer & Pengaturan Sistem

**Goal:** Implement staff management (CRUD, active/deactive status, activity logging), customer management (CRUD, soft delete), and system settings management (logo, company name, address, phone, late fee per day).

---

## Task 1: Create Activity Logs Migration
Create `activity_logs` table to track admin actions:
- `user_id` (foreign key)
- `action` (string)
- `description` (text)
- `ip_address` (string)
- `created_at`

## Task 2: Models & Services
1. **Activity Logger**: Helper/Service to record logs (`ActivityLogService`).
2. **StaffService**: CRUD methods for User with roles `admin` and `owner`. Logs actions.
3. **CustomerService**: CRUD methods for User with role `customer`.
4. **SettingService**: Read and write system settings dynamically.

## Task 3: Controllers & Routes
1. **StaffController**: Owner-only endpoints (`/owner/staff`) to manage staff and view their activity logs.
2. **CustomerController**: Admin/owner endpoints (`/admin/customers`) to manage customers.
3. **SettingController**: Owner-only endpoints (`/owner/settings`) to view and save settings.

## Task 4: UI Development (Vue)
1. `StaffList.vue` & `StaffForm.vue`: Manage administrative staff.
2. `StaffActivityLog.vue`: View logged activities of staff members.
3. `CustomerList.vue` & `CustomerDetail.vue`: View and manage customers.
4. `Settings.vue`: System configuration editor.

## Task 5: Feature Tests
1. Verify staff CRUD operations and authorization rules.
2. Verify customer management operations.
3. Verify settings save and updates.
