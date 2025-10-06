-- Fix Assignment Department Pivot Table Column Names

-- 1. Check current table structure
DESCRIBE assignment_department;

-- 2. If the column is named 'new_department_id', rename it to 'department_id'
ALTER TABLE assignment_department 
CHANGE COLUMN new_department_id department_id BIGINT UNSIGNED NOT NULL;

-- 3. Re-add the foreign key constraint
ALTER TABLE assignment_department 
ADD CONSTRAINT assignment_department_department_id_foreign 
FOREIGN KEY (department_id) REFERENCES new_departments(id) ON DELETE CASCADE;

-- 4. Verify the fix
DESCRIBE assignment_department;

-- 5. Check if there are any existing records
SELECT COUNT(*) as record_count FROM assignment_department;
