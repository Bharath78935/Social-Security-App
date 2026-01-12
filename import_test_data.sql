-- ═══════════════════════════════════════════════════════════════
-- COMPLETE TEST DATA FOR SOCIETY SECURITY SOLUTION
-- Corrected to match your actual database schema
-- ═══════════════════════════════════════════════════════════════

USE sss_db;

-- Clear existing data
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE visitors;
TRUNCATE TABLE regular_visitors;
TRUNCATE TABLE maintenance_details;
TRUNCATE TABLE staff_details;
TRUNCATE TABLE residents;
TRUNCATE TABLE users;
TRUNCATE TABLE flats;
TRUNCATE TABLE buildings;
SET FOREIGN_KEY_CHECKS = 1;

-- ═══════════════════════════════════════════════════════════════
-- 1. BUILDINGS
-- ═══════════════════════════════════════════════════════════════
INSERT INTO buildings (building_name, building_address, total_floors, total_flats, created_at) VALUES
('Tower A', '123 Main Street, Central Park Area', 10, 40, NOW()),
('Tower B', '456 Garden Road, Near Market', 8, 32, NOW()),
('Block C', '789 Lake View Avenue', 5, 20, NOW());

-- ═══════════════════════════════════════════════════════════════
-- 2. FLATS
-- ═══════════════════════════════════════════════════════════════
INSERT INTO flats (building_id, flat_number, floor_number, bhk_type, resident_name, resident_phone, created_at) VALUES
-- Tower A Flats
(1, 'A101', 1, '2BHK', 'John Doe', '9876543210', NOW()),
(1, 'A102', 1, '3BHK', 'Emily Davis', '9876543215', NOW()),
(1, 'A201', 2, '3BHK', 'Sarah Smith', '9876543211', NOW()),
(1, 'A202', 2, '2BHK', NULL, NULL, NOW()),
(1, 'A301', 3, '3BHK', NULL, NULL, NOW()),

-- Tower B Flats
(2, 'B101', 1, '2BHK', 'Mike Johnson', '9876543212', NOW()),
(2, 'B102', 1, '2BHK', 'David Wilson', '9876543216', NOW()),
(2, 'B201', 2, '3BHK', 'Lisa Brown', '9876543217', NOW()),
(2, 'B202', 2, '4BHK', NULL, NULL, NOW()),
(2, 'B301', 3, '3BHK', NULL, NULL, NOW()),

-- Block C Flats
(3, 'C101', 1, '1BHK', NULL, NULL, NOW()),
(3, 'C102', 1, '2BHK', NULL, NULL, NOW()),
(3, 'C201', 2, '2BHK', NULL, NULL, NOW());

-- ═══════════════════════════════════════════════════════════════
-- 3. USERS (Admin, Supervisor, Residents)
-- ═══════════════════════════════════════════════════════════════
INSERT INTO users (username, password, user_role, flat_id, created_at) VALUES
-- System Users
('admin', MD5('admin123'), 'admin', NULL, NOW()),
('supervisor', MD5('super123'), 'supervisor', NULL, NOW()),

-- Residents with flats assigned
('johndoe', MD5('john123'), 'resident', 1, NOW()),
('sarahsmith', MD5('sarah123'), 'resident', 3, NOW()),
('mikejohnson', MD5('mike123'), 'resident', 6, NOW()),
('emilydavis', MD5('emily123'), 'resident', 2, NOW()),
('davidwilson', MD5('david123'), 'resident', 7, NOW()),
('lisabrown', MD5('lisa123'), 'resident', 8, NOW());

-- ═══════════════════════════════════════════════════════════════
-- 4. RESIDENTS DETAILS
-- ═══════════════════════════════════════════════════════════════
INSERT INTO residents (user_id, flat_id, full_name, phone, email, is_owner, created_at) VALUES
(3, 1, 'John Doe', '9876543210', 'john.doe@email.com', 1, NOW()),
(4, 3, 'Sarah Smith', '9876543211', 'sarah.smith@email.com', 1, NOW()),
(5, 6, 'Mike Johnson', '9876543212', 'mike.johnson@email.com', 1, NOW()),
(6, 2, 'Emily Davis', '9876543215', 'emily.davis@email.com', 1, NOW()),
(7, 7, 'David Wilson', '9876543216', 'david.wilson@email.com', 0, NOW()),
(8, 8, 'Lisa Brown', '9876543217', 'lisa.brown@email.com', 1, NOW());

-- ═══════════════════════════════════════════════════════════════
-- 5. STAFF 
-- ═══════════════════════════════════════════════════════════════
INSERT INTO staff_details (staff_name, staff_type, phone, shift_timing, salary, joining_date, created_at) VALUES
('Rajesh Kumar', 'security', '9123456789', 'Morning (6 AM - 2 PM)', 15000.00, DATE_SUB(NOW(), INTERVAL 6 MONTH), NOW()),
('Suresh Patel', 'security', '9123456790', 'Evening (2 PM - 10 PM)', 15000.00, DATE_SUB(NOW(), INTERVAL 4 MONTH), NOW()),
('Ramesh Singh', 'security', '9123456791', 'Night (10 PM - 6 AM)', 16000.00, DATE_SUB(NOW(), INTERVAL 8 MONTH), NOW()),
('Priya Sharma', 'cleaning', '9123456792', 'Morning (8 AM - 4 PM)', 12000.00, DATE_SUB(NOW(), INTERVAL 1 YEAR), NOW()),
('Amit Verma', 'gardener', '9123456793', 'Day (9 AM - 5 PM)', 13000.00, DATE_SUB(NOW(), INTERVAL 3 MONTH), NOW()),
('Lakshmi Reddy', 'cleaning', '9123456794', 'Evening (12 PM - 8 PM)', 12000.00, DATE_SUB(NOW(), INTERVAL 5 MONTH), NOW());

-- ═══════════════════════════════════════════════════════════════
-- 6. REGULAR VISITORS 
-- ═══════════════════════════════════════════════════════════════
INSERT INTO regular_visitors (flat_id, visitor_name, visitor_phone, visitor_type, security_code, created_at) VALUES
-- John Doe's flat (A101)
(1, 'Sunita Devi', '9988776655', 'house_help', 'SEC001', NOW()),
(1, 'Ravi Kumar', '9988776656', 'vendor', 'SEC002', NOW()),

-- Sarah Smith's flat (A201)
(3, 'Geeta Bai', '9988776657', 'house_help', 'SEC003', NOW()),
(3, 'Vinod Driver', '9988776658', 'other', 'SEC004', NOW()),

-- Mike Johnson's flat (B101)
(6, 'Kamala Devi', '9988776659', 'house_help', 'SEC005', NOW()),

-- Emily Davis's flat (A102)
(2, 'Rita Bai', '9988776660', 'house_help', 'SEC006', NOW()),

-- David Wilson's flat (B102)
(7, 'Amazon Delivery', '9988776661', 'vendor', 'SEC007', NOW()),

-- Lisa Brown's flat (B201)
(8, 'Swiggy Delivery', '9988776662', 'vendor', 'SEC008', NOW());

-- ═══════════════════════════════════════════════════════════════
-- 7. VISITORS (One-time visitors)
-- ═══════════════════════════════════════════════════════════════
INSERT INTO visitors (flat_id, visitor_name, visitor_phone, purpose_of_visit, visit_date, visit_time, status, created_at) VALUES
-- Pending approvals for John Doe (flat_id = 1)
(1, 'Rahul Sharma', '9876000001', 'Personal Visit', CURDATE(), '10:30:00', 'pending', NOW()),
(1, 'Priya Gupta', '9876000002', 'Business Meeting', CURDATE(), '14:00:00', 'pending', NOW()),

-- Approved visitors for John Doe
(1, 'Amit Verma', '9876000003', 'Family Visit', CURDATE(), '11:00:00', 'approved', NOW()),
(1, 'Neha Singh', '9876000004', 'Friend', DATE_SUB(CURDATE(), INTERVAL 1 DAY), '15:30:00', 'approved', DATE_SUB(NOW(), INTERVAL 1 DAY)),

-- Pending for Sarah Smith (flat_id = 3)
(3, 'Vikram Patel', '9876000005', 'Plumber Service', CURDATE(), '09:00:00', 'pending', NOW()),

-- Approved for Sarah Smith
(3, 'Kavita Joshi', '9876000006', 'Relative', CURDATE(), '16:00:00', 'approved', NOW()),
(3, 'Sunil Kumar', '9876000007', 'Business', DATE_SUB(CURDATE(), INTERVAL 2 DAY), '10:00:00', 'approved', DATE_SUB(NOW(), INTERVAL 2 DAY)),

-- For Mike Johnson (flat_id = 6)
(6, 'Rajiv Mehta', '9876000008', 'Friend', CURDATE(), '18:00:00', 'pending', NOW()),
(6, 'Pooja Reddy', '9876000009', 'Colleague', CURDATE(), '12:30:00', 'approved', NOW()),

-- For Emily Davis (flat_id = 2)
(2, 'Arjun Kapoor', '9876000010', 'Delivery', CURDATE(), '13:00:00', 'approved', NOW()),
(2, 'Sneha Desai', '9876000011', 'Personal', CURDATE(), '17:00:00', 'pending', NOW()),

-- For David Wilson (flat_id = 7)
(7, 'Kiran Shah', '9876000012', 'Electrician', CURDATE(), '11:30:00', 'pending', NOW()),
(7, 'Mohan Das', '9876000013', 'Friend', DATE_SUB(CURDATE(), INTERVAL 1 DAY), '19:00:00', 'approved', DATE_SUB(NOW(), INTERVAL 1 DAY)),

-- For Lisa Brown (flat_id = 8)
(8, 'Anita Rao', '9876000014', 'Sister', CURDATE(), '10:00:00', 'approved', NOW()),
(8, 'Vijay Kumar', '9876000015', 'Carpenter', CURDATE(), '15:00:00', 'pending', NOW());

-- ═══════════════════════════════════════════════════════════════
-- 8. MAINTENANCE DETAILS
-- ═══════════════════════════════════════════════════════════════
INSERT INTO maintenance_details (flat_id, amount, due_date, payment_date, payment_mode, status, created_at) VALUES
-- John Doe's flat (A101) - 2BHK
(1, 3500.00, DATE_SUB(CURDATE(), INTERVAL 5 DAY), DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'online', 'paid', DATE_SUB(NOW(), INTERVAL 30 DAY)),
(1, 3500.00, DATE_ADD(CURDATE(), INTERVAL 25 DAY), NULL, NULL, 'due', NOW()),

-- Sarah Smith's flat (A201) - 3BHK
(3, 4500.00, DATE_SUB(CURDATE(), INTERVAL 10 DAY), NULL, NULL, 'overdue', DATE_SUB(NOW(), INTERVAL 35 DAY)),
(3, 4500.00, DATE_ADD(CURDATE(), INTERVAL 20 DAY), NULL, NULL, 'due', NOW()),

-- Mike Johnson's flat (B101) - 2BHK
(6, 3500.00, DATE_SUB(CURDATE(), INTERVAL 2 DAY), CURDATE(), 'cash', 'paid', DATE_SUB(NOW(), INTERVAL 32 DAY)),
(6, 3500.00, DATE_ADD(CURDATE(), INTERVAL 28 DAY), NULL, NULL, 'due', NOW()),

-- Emily Davis's flat (A102) - 3BHK
(2, 4500.00, DATE_SUB(CURDATE(), INTERVAL 15 DAY), DATE_SUB(CURDATE(), INTERVAL 12 DAY), 'cheque', 'paid', DATE_SUB(NOW(), INTERVAL 40 DAY)),
(2, 4500.00, DATE_ADD(CURDATE(), INTERVAL 15 DAY), NULL, NULL, 'due', NOW()),

-- David Wilson's flat (B102) - 2BHK (Overdue)
(7, 3500.00, DATE_SUB(CURDATE(), INTERVAL 30 DAY), NULL, NULL, 'overdue', DATE_SUB(NOW(), INTERVAL 60 DAY)),
(7, 3500.00, CURDATE(), NULL, NULL, 'due', DATE_SUB(NOW(), INTERVAL 30 DAY)),

-- Lisa Brown's flat (B201) - 3BHK
(8, 4500.00, DATE_SUB(CURDATE(), INTERVAL 7 DAY), DATE_SUB(CURDATE(), INTERVAL 5 DAY), 'upi', 'paid', DATE_SUB(NOW(), INTERVAL 37 DAY)),
(8, 4500.00, DATE_ADD(CURDATE(), INTERVAL 23 DAY), NULL, NULL, 'due', NOW());

-- ═══════════════════════════════════════════════════════════════
-- DONE! Data imported successfully
-- ═══════════════════════════════════════════════════════════════

SELECT '✅ All test data imported successfully!' as status;
SELECT 'Login credentials are in LOGIN_CREDENTIALS.txt file' as note;
