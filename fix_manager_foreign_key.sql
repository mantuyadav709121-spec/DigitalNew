-- Fix Manager Assignment Foreign Key Issues

-- 1. Check current manager_id values in employees table
SELECT 
    e.id as employee_id,
    e.name as employee_name,
    e.manager_id,
    m.name as manager_name,
    m.id as manager_employee_id
FROM employees e
LEFT JOIN employees m ON e.manager_id = m.id
WHERE e.manager_id IS NOT NULL;

-- 2. Find employees with manager_id that references users instead of employees
SELECT 
    e.id as employee_id,
    e.name as employee_name,
    e.manager_id,
    u.name as user_name,
    u_emp.id as correct_manager_employee_id
FROM employees e
JOIN users u ON e.manager_id = u.id
LEFT JOIN employees u_emp ON u.id = u_emp.user_id
WHERE e.manager_id IS NOT NULL;

-- 3. Fix manager_id values that reference users instead of employees
UPDATE employees e
JOIN users u ON e.manager_id = u.id
JOIN employees u_emp ON u.id = u_emp.user_id
SET e.manager_id = u_emp.id
WHERE e.manager_id IS NOT NULL;

-- 4. Clear manager_id for employees where manager doesn't have employee record
UPDATE employees e
JOIN users u ON e.manager_id = u.id
LEFT JOIN employees u_emp ON u.id = u_emp.user_id
SET e.manager_id = NULL
WHERE e.manager_id IS NOT NULL AND u_emp.id IS NULL;

-- 5. Verify the fix
SELECT 
    e.id as employee_id,
    e.name as employee_name,
    e.manager_id,
    m.name as manager_name
FROM employees e
LEFT JOIN employees m ON e.manager_id = m.id
WHERE e.manager_id IS NOT NULL;

-- 6. Check ManagerAssignment table
SELECT 
    ma.id as assignment_id,
    ma.employee_id as user_id,
    ma.manager_id as manager_user_id,
    u1.name as employee_name,
    u2.name as manager_name,
    e1.id as employee_record_id,
    e2.id as manager_employee_record_id
FROM manager_assignments ma
JOIN users u1 ON ma.employee_id = u1.id
JOIN users u2 ON ma.manager_id = u2.id
LEFT JOIN employees e1 ON u1.id = e1.user_id
LEFT JOIN employees e2 ON u2.id = e2.user_id;
