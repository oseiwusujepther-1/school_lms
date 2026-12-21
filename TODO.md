# Task: Show headteacher & teacher usernames/passwords in admin dashboard

## Steps

- [x] Create `_add_password_plain.php` migration script (adds `password_plain` column to `users`, seeds admin/headteacher defaults)
- [x] Update `teacher_register.php` to store plaintext password in `password_plain`
- [x] Update `admin/dashboard.php` to show a "Staff Login Credentials" card (headteacher + all teachers with username & password)
- [x] Update `change_password.php` to keep `password_plain` in sync
- [x] Update `admin/reset_password.php` to keep `password_plain` in sync
- [x] Update `forgot_password.php` to keep `password_plain` in sync
- [x] Update `database.sql` schema to include `password_plain` column
- [x] Remove default credentials footer from `index.php` login form
- [x] Run migration script and verify admin dashboard
- [x] Simplify Staff Login Credentials table to show only Role, Name, Username, Password

# Task: Show learners per class (total, boys, girls) in headteacher dashboard

## Steps

- [x] Add query to count total learners, boys, and girls per class in `headteacher/dashboard.php`
- [x] Add "Learners per Class" table card with grand total row
- [x] Verify query works against database

# Task: Weekly Enrollment Tracking table in headteacher dashboard

## Steps

- [x] Create `_add_weekly_enrollment.php` migration (adds `weekly_enrollment` table)
- [x] Run migration to create table
- [x] Add weekly enrollment save form (term, year, date, week no, class, active boys/girls, dropout boys/girls)
- [x] Add weekly enrollment records table with computed totals (active total, dropout total, grand total)
- [x] Add delete action for weekly records
- [x] Update `database.sql` to include `weekly_enrollment` table for fresh installs
- [x] Verify dashboard renders and test data displays correctly

# Task: Staff Daily Attendance table in headteacher dashboard

## Steps

- [x] Create `_add_staff_attendance.php` migration (adds `staff_attendance` table)
- [x] Run migration to create table
- [x] Update `database.sql` to include `staff_attendance` table for fresh installs
- [x] Build staff roster (headteacher from `users` + approved teachers from `teachers`)
- [x] Add week selector (term, year, date) with auto Monday–Friday computation & week number
- [x] Add prev/next week navigation
- [x] Add daily attendance table (Term, Year, Week No., Staff ID, Fullname, Mon–Fri [arrival/departure], Total)
- [x] Add present (1) / absent (0) checkbox indicator per day
- [x] Add inline arrival & departure time inputs (enabled only when present is ticked)
- [x] Add save handler with upsert (insert/update) logic per week
- [x] Auto-calculate weekly present total per staff
- [x] Add JS toggleDay/updateRowTotal helpers in `assets/js/app.js`
- [x] Verify database table structure and sample insert/retrieve works
- [x] PHP syntax check passes

# Task: Matron / Cook Daily Feeding Records table in headteacher dashboard

## Steps

- [x] Create `_add_matron_records.php` migration (adds `matron_records` table)
- [x] Run migration to create table
- [x] Update `database.sql` to include `matron_records` table for fresh installs
- [x] Add matron record save form (date, day, meal type, food type, portions, matron_name)
- [x] Add daily feeding records table (Date, Day, Matron Name, Meal Type, Food Cooked, Portions, Action)
- [x] Add delete action for matron records
- [x] Add auto-calculated summary table (per food type: times served, total portions)
- [x] Add `matron_name` column and remove `cost` column from `matron_records` table
- [x] Update `database.sql` schema to include `matron_name` and drop `cost`
- [x] Verify database schema (matron_name present, cost removed)
- [x] PHP syntax check passes
