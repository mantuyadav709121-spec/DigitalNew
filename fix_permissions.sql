-- Fix Permission System for All Group IDs

-- 1. Check all roles and their group_manager_id
SELECT id, name, group_manager_id, created_at 
FROM roles 
ORDER BY group_manager_id;

-- 2. Check all permissions
SELECT id, name, display_name, description 
FROM permissions 
ORDER BY name;

-- 3. Check role_permissions assignments
SELECT 
    r.id as role_id,
    r.name as role_name,
    r.group_manager_id,
    p.id as permission_id,
    p.name as permission_name
FROM roles r
LEFT JOIN role_permissions rp ON r.id = rp.role_id
LEFT JOIN permissions p ON rp.permission_id = p.id
ORDER BY r.group_manager_id, p.name;

-- 4. Check employees with role assignments
SELECT 
    u.id as user_id,
    u.name as user_name,
    u.email,
    e.role_id as employee_role_id,
    r.name as role_name,
    r.group_manager_id
FROM users u
JOIN employees e ON e.user_id = u.id
LEFT JOIN roles r ON r.group_manager_id = e.role_id
WHERE e.role_id IS NOT NULL
ORDER BY e.role_id;

-- 5. Check if permissions are assigned to roles with specific group_manager_id
-- Replace '6' with the group ID you're testing
SELECT 
    r.id,
    r.name,
    r.group_manager_id,
    COUNT(rp.permission_id) as permission_count
FROM roles r
LEFT JOIN role_permissions rp ON r.id = rp.role_id
WHERE r.group_manager_id = '6'  -- Change this to your group ID
GROUP BY r.id, r.name, r.group_manager_id;

-- 6. Assign permissions to a specific role (example for group 6)
-- First, find the role ID for group 6
-- SELECT id FROM roles WHERE group_manager_id = '6';

-- Then assign permissions (replace ROLE_ID with actual role ID)
-- INSERT INTO role_permissions (role_id, permission_id, created_at, updated_at)
-- SELECT ROLE_ID, p.id, NOW(), NOW()
-- FROM permissions p
-- WHERE p.name IN ('manage_users', 'manage_roles', 'access.assignments', 'access.users')
-- AND NOT EXISTS (
--     SELECT 1 FROM role_permissions rp 
--     WHERE rp.role_id = ROLE_ID AND rp.permission_id = p.id
-- );

-- 7. Verify permission assignment worked
-- SELECT 
--     r.name as role_name,
--     p.name as permission_name
-- FROM roles r
-- JOIN role_permissions rp ON r.id = rp.role_id
-- JOIN permissions p ON rp.permission_id = p.id
-- WHERE r.group_manager_id = '6'  -- Change this to your group ID
-- ORDER BY p.name;
