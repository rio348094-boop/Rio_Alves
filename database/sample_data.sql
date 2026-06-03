-- Sample Data for Car Repair Shop Database

USE car_repair_shop;

-- Insert Sample Users
INSERT INTO users (username, email, password_hash, role, status) VALUES
('admin', 'admin@carrepair.com', '$2y$10$hash_here_admin', 'Admin', 'Active'),
('manager1', 'manager@carrepair.com', '$2y$10$hash_here_manager', 'Manager', 'Active'),
('tech1', 'tech1@carrepair.com', '$2y$10$hash_here_tech1', 'Technician', 'Active'),
('tech2', 'tech2@carrepair.com', '$2y$10$hash_here_tech2', 'Technician', 'Active'),
('accountant', 'accountant@carrepair.com', '$2y$10$hash_here_accountant', 'Accountant', 'Active');

-- Insert Sample Customers
INSERT INTO customers (name, email, phone, address, city, state, zip_code, customer_type, status) VALUES
('John Doe', 'john@example.com', '555-0001', '123 Main St', 'Springfield', 'IL', '62701', 'Individual', 'Active'),
('Jane Smith', 'jane@example.com', '555-0002', '456 Oak Ave', 'Springfield', 'IL', '62702', 'Individual', 'Active'),
('ABC Corporation', 'contact@abccorp.com', '555-0003', '789 Business Blvd', 'Springfield', 'IL', '62703', 'Corporate', 'Active'),
('Michael Johnson', 'michael@example.com', '555-0004', '321 Elm St', 'Springfield', 'IL', '62704', 'Individual', 'Active'),
('Sarah Williams', 'sarah@example.com', '555-0005', '654 Pine Rd', 'Springfield', 'IL', '62705', 'Individual', 'Active');

-- Insert Sample Staff
INSERT INTO staff (name, email, phone, position, specialization, hire_date, salary, qualification, status) VALUES
('Robert Brown', 'robert@carrepair.com', '555-1001', 'Lead Technician', 'Engine Repair', '2020-01-15', 45000, 'ASE Master Mechanic', 'Active'),
('Emily Davis', 'emily@carrepair.com', '555-1002', 'Technician', 'Electrical Systems', '2021-06-20', 38000, 'ASE Certified', 'Active'),
('David Martinez', 'david@carrepair.com', '555-1003', 'Technician', 'Transmission Repair', '2021-08-10', 38000, 'ASE Certified', 'Active'),
('Lisa Anderson', 'lisa@carrepair.com', '555-1004', 'Service Advisor', 'Customer Service', '2020-03-01', 32000, 'High School Diploma', 'Active'),
('James Taylor', 'james@carrepair.com', '555-1005', 'Shop Manager', 'General Management', '2019-05-15', 55000, 'Bachelor in Business', 'Active');

-- Insert Sample Vehicles
INSERT INTO vehicles (customer_id, registration_number, make, model, year, color, vin, fuel_type, transmission, mileage, status) VALUES
(1, 'ABC-1234', 'Toyota', 'Camry', 2018, 'Silver', '1234567890ABCDEF1', 'Petrol', 'Automatic', 65000, 'Active'),
(2, 'XYZ-5678', 'Honda', 'Civic', 2017, 'Blue', 'ABCDEF1234567890X', 'Petrol', 'Manual', 75000, 'Active'),
(3, 'CORP-001', 'Ford', 'F-150', 2019, 'Black', 'ZYXWVU9876543210F', 'Diesel', 'Automatic', 45000, 'Active'),
(4, 'MJ-2021', 'BMW', 'X5', 2021, 'White', 'BMW1234567890ABCD', 'Petrol', 'Automatic', 25000, 'Active'),
(5, 'SW-1995', 'Chevrolet', 'Malibu', 2016, 'Red', 'CHEV1234567890XYZ', 'Petrol', 'Automatic', 95000, 'Active');

-- Insert Sample Inventory
INSERT INTO inventory (part_code, part_name, description, category, quantity_in_stock, minimum_stock_level, maximum_stock_level, unit_cost, selling_price, reorder_status, status) VALUES
('OIL-001', 'Synthetic Motor Oil 5W-30', 'Premium synthetic motor oil for all vehicles', 'Fluids', 50, 10, 100, 25, 35, 'Available', 'Active'),
('FILTER-001', 'Engine Air Filter', 'Standard air filter for most vehicles', 'Filters', 30, 5, 50, 8, 15, 'Available', 'Active'),
('BRAKE-001', 'Brake Pad Set', 'Standard brake pad set', 'Brakes', 15, 5, 30, 45, 85, 'Available', 'Active'),
('SPARK-001', 'Spark Plugs (Set of 4)', 'Standard spark plugs', 'Electrical', 20, 5, 40, 12, 25, 'Available', 'Active'),
('BATT-001', '12V Car Battery', 'Standard 12V car battery', 'Electrical', 8, 2, 15, 80, 150, 'Low Stock', 'Active'),
('BELT-001', 'Serpentine Belt', 'Standard serpentine belt', 'Engine', 12, 3, 20, 22, 45, 'Available', 'Active');

-- Insert Sample Tools & Equipment
INSERT INTO tools_equipment (equipment_code, equipment_name, equipment_type, purchase_date, purchase_cost, current_value, supplier, status) VALUES
('TOOL-001', 'Hydraulic Car Jack', 'Lifting Equipment', '2020-01-10', 500, 450, 'Auto Equipment Inc', 'Available'),
('TOOL-002', 'Digital Multimeter', 'Testing Equipment', '2020-06-15', 150, 120, 'Tech Tools Ltd', 'Available'),
('TOOL-003', 'Torque Wrench Set', 'Precision Tools', '2019-12-20', 300, 250, 'Auto Equipment Inc', 'Available'),
('TOOL-004', 'Diagnostic Scanner', 'Computer Equipment', '2021-03-01', 2000, 1800, 'Tech Tools Ltd', 'In Use'),
('TOOL-005', 'Pneumatic Impact Wrench', 'Power Tools', '2020-08-30', 400, 350, 'Auto Equipment Inc', 'Available');

-- Insert Sample Job Sheets
INSERT INTO job_sheets (job_number, customer_id, vehicle_id, job_date, description, status, priority, assigned_staff_id, estimated_cost, actual_cost) VALUES
('JOB-001', 1, 1, '2024-06-01', 'Regular maintenance - oil change, filter replacement', 'Completed', 'Medium', 1, 150, 145),
('JOB-002', 2, 2, '2024-06-02', 'Brake pad replacement and rotor service', 'Completed', 'High', 1, 250, 280),
('JOB-003', 3, 3, '2024-06-03', 'Transmission fluid check and top-up', 'In Progress', 'Medium', 3, 100, NULL),
('JOB-004', 4, 4, '2024-06-04', 'Battery replacement', 'New', 'Low', 2, 200, NULL),
('JOB-005', 5, 5, '2024-06-05', 'Engine diagnostic and repair', 'Pending Review', 'High', 1, 500, 550);

-- Insert Sample Invoices
INSERT INTO invoices (invoice_number, job_sheet_id, customer_id, invoice_date, due_date, subtotal, tax_rate, tax_amount, total_amount, paid_amount, status) VALUES
('INV-001', 1, 1, '2024-06-01', '2024-06-15', 145, 10, 14.50, 159.50, 159.50, 'Paid'),
('INV-002', 2, 2, '2024-06-02', '2024-06-16', 280, 10, 28, 308, 0, 'Sent'),
('INV-003', 5, 5, '2024-06-05', '2024-06-19', 550, 10, 55, 605, 300, 'Partial');
