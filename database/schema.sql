-- Car Repair Shop Database Schema

CREATE DATABASE IF NOT EXISTS car_repair_shop;
USE car_repair_shop;

-- ==================== CUSTOMER TABLE ====================
CREATE TABLE customers (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100),
  phone VARCHAR(20) NOT NULL,
  address TEXT,
  city VARCHAR(50),
  state VARCHAR(50),
  zip_code VARCHAR(10),
  customer_type ENUM('Individual', 'Corporate') DEFAULT 'Individual',
  registration_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  status ENUM('Active', 'Inactive') DEFAULT 'Active',
  notes TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY unique_phone (phone),
  INDEX idx_name (name),
  INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================== VEHICLES TABLE ====================
CREATE TABLE vehicles (
  id INT PRIMARY KEY AUTO_INCREMENT,
  customer_id INT NOT NULL,
  registration_number VARCHAR(50) UNIQUE NOT NULL,
  make VARCHAR(50),
  model VARCHAR(50),
  year INT,
  color VARCHAR(30),
  vin VARCHAR(50) UNIQUE,
  engine_number VARCHAR(50),
  fuel_type ENUM('Petrol', 'Diesel', 'Hybrid', 'Electric') DEFAULT 'Petrol',
  transmission ENUM('Manual', 'Automatic') DEFAULT 'Manual',
  mileage INT DEFAULT 0,
  service_date DATE,
  status ENUM('Active', 'Inactive') DEFAULT 'Active',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
  INDEX idx_registration (registration_number),
  INDEX idx_customer (customer_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================== JOB SHEET TABLE ====================
CREATE TABLE job_sheets (
  id INT PRIMARY KEY AUTO_INCREMENT,
  job_number VARCHAR(50) UNIQUE NOT NULL,
  customer_id INT NOT NULL,
  vehicle_id INT NOT NULL,
  job_date DATE NOT NULL,
  description TEXT,
  status ENUM('New', 'In Progress', 'Completed', 'Pending Review', 'On Hold') DEFAULT 'New',
  priority ENUM('Low', 'Medium', 'High', 'Urgent') DEFAULT 'Medium',
  assigned_staff_id INT,
  start_date DATETIME,
  completion_date DATETIME,
  estimated_cost DECIMAL(10, 2),
  actual_cost DECIMAL(10, 2),
  notes TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customers(id),
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id),
  FOREIGN KEY (assigned_staff_id) REFERENCES staff(id),
  INDEX idx_job_number (job_number),
  INDEX idx_status (status),
  INDEX idx_job_date (job_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================== JOB ITEMS TABLE ====================
CREATE TABLE job_items (
  id INT PRIMARY KEY AUTO_INCREMENT,
  job_sheet_id INT NOT NULL,
  item_description VARCHAR(255),
  quantity INT DEFAULT 1,
  unit_rate DECIMAL(10, 2),
  total_amount DECIMAL(10, 2),
  item_type ENUM('Labor', 'Parts', 'Service') DEFAULT 'Service',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (job_sheet_id) REFERENCES job_sheets(id) ON DELETE CASCADE,
  INDEX idx_job_sheet (job_sheet_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================== INVENTORY TABLE ====================
CREATE TABLE inventory (
  id INT PRIMARY KEY AUTO_INCREMENT,
  part_code VARCHAR(50) UNIQUE NOT NULL,
  part_name VARCHAR(100) NOT NULL,
  description TEXT,
  category VARCHAR(50),
  quantity_in_stock INT DEFAULT 0,
  minimum_stock_level INT DEFAULT 10,
  maximum_stock_level INT DEFAULT 100,
  unit_cost DECIMAL(10, 2),
  selling_price DECIMAL(10, 2),
  supplier_id INT,
  reorder_status ENUM('Available', 'Low Stock', 'Out of Stock') DEFAULT 'Available',
  status ENUM('Active', 'Inactive') DEFAULT 'Active',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_part_code (part_code),
  INDEX idx_category (category),
  INDEX idx_reorder_status (reorder_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================== INVENTORY TRANSACTIONS TABLE ====================
CREATE TABLE inventory_transactions (
  id INT PRIMARY KEY AUTO_INCREMENT,
  inventory_id INT NOT NULL,
  transaction_type ENUM('In', 'Out', 'Adjustment') DEFAULT 'Out',
  quantity INT NOT NULL,
  reference_id INT,
  reference_type VARCHAR(50),
  notes TEXT,
  created_by INT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (inventory_id) REFERENCES inventory(id),
  INDEX idx_inventory (inventory_id),
  INDEX idx_transaction_date (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================== STAFF TABLE ====================
CREATE TABLE staff (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100),
  phone VARCHAR(20),
  position VARCHAR(50),
  specialization VARCHAR(100),
  hire_date DATE,
  salary DECIMAL(10, 2),
  qualification TEXT,
  status ENUM('Active', 'Inactive', 'On Leave') DEFAULT 'Active',
  user_id INT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_status (status),
  INDEX idx_position (position)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================== STAFF TRAINING TABLE ====================
CREATE TABLE staff_training (
  id INT PRIMARY KEY AUTO_INCREMENT,
  staff_id INT NOT NULL,
  training_name VARCHAR(100) NOT NULL,
  training_type VARCHAR(50),
  provider VARCHAR(100),
  start_date DATE,
  end_date DATE,
  certification_number VARCHAR(50),
  status ENUM('Completed', 'In Progress', 'Pending') DEFAULT 'Pending',
  cost DECIMAL(10, 2),
  certificate_file VARCHAR(255),
  renewal_date DATE,
  notes TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE,
  INDEX idx_staff (staff_id),
  INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================== TOOLS & EQUIPMENT TABLE ====================
CREATE TABLE tools_equipment (
  id INT PRIMARY KEY AUTO_INCREMENT,
  equipment_code VARCHAR(50) UNIQUE NOT NULL,
  equipment_name VARCHAR(100) NOT NULL,
  equipment_type VARCHAR(50),
  description TEXT,
  purchase_date DATE,
  purchase_cost DECIMAL(10, 2),
  current_value DECIMAL(10, 2),
  supplier VARCHAR(100),
  warranty_expiry DATE,
  maintenance_schedule VARCHAR(100),
  last_maintenance_date DATE,
  next_maintenance_date DATE,
  assigned_to INT,
  location VARCHAR(100),
  status ENUM('Available', 'In Use', 'Under Maintenance', 'Retired') DEFAULT 'Available',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (assigned_to) REFERENCES staff(id),
  INDEX idx_equipment_code (equipment_code),
  INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================== TOOLS MAINTENANCE TABLE ====================
CREATE TABLE tools_maintenance (
  id INT PRIMARY KEY AUTO_INCREMENT,
  equipment_id INT NOT NULL,
  maintenance_date DATE,
  maintenance_type VARCHAR(50),
  description TEXT,
  cost DECIMAL(10, 2),
  performed_by INT,
  status ENUM('Pending', 'Completed') DEFAULT 'Pending',
  notes TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (equipment_id) REFERENCES tools_equipment(id) ON DELETE CASCADE,
  FOREIGN KEY (performed_by) REFERENCES staff(id),
  INDEX idx_equipment (equipment_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================== COMPLAINTS TABLE ====================
CREATE TABLE complaints (
  id INT PRIMARY KEY AUTO_INCREMENT,
  complaint_number VARCHAR(50) UNIQUE NOT NULL,
  customer_id INT NOT NULL,
  job_sheet_id INT,
  complaint_date DATE NOT NULL,
  complaint_type VARCHAR(50),
  description TEXT NOT NULL,
  status ENUM('Open', 'In Progress', 'Resolved', 'Closed') DEFAULT 'Open',
  priority ENUM('Low', 'Medium', 'High', 'Urgent') DEFAULT 'Medium',
  assigned_to INT,
  resolution TEXT,
  resolution_date DATE,
  compensation_amount DECIMAL(10, 2),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customers(id),
  FOREIGN KEY (job_sheet_id) REFERENCES job_sheets(id),
  FOREIGN KEY (assigned_to) REFERENCES staff(id),
  INDEX idx_complaint_number (complaint_number),
  INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================== REWORK TABLE ====================
CREATE TABLE rework (
  id INT PRIMARY KEY AUTO_INCREMENT,
  rework_number VARCHAR(50) UNIQUE NOT NULL,
  original_job_id INT NOT NULL,
  complaint_id INT,
  rework_date DATE,
  reason TEXT,
  description TEXT,
  assigned_staff_id INT,
  status ENUM('New', 'In Progress', 'Completed', 'Pending Review') DEFAULT 'New',
  priority ENUM('Low', 'Medium', 'High', 'Urgent') DEFAULT 'Medium',
  estimated_cost DECIMAL(10, 2),
  actual_cost DECIMAL(10, 2),
  completion_date DATE,
  notes TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (original_job_id) REFERENCES job_sheets(id),
  FOREIGN KEY (complaint_id) REFERENCES complaints(id),
  FOREIGN KEY (assigned_staff_id) REFERENCES staff(id),
  INDEX idx_rework_number (rework_number),
  INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================== INVOICES TABLE ====================
CREATE TABLE invoices (
  id INT PRIMARY KEY AUTO_INCREMENT,
  invoice_number VARCHAR(50) UNIQUE NOT NULL,
  job_sheet_id INT NOT NULL,
  customer_id INT NOT NULL,
  invoice_date DATE NOT NULL,
  due_date DATE,
  subtotal DECIMAL(10, 2),
  tax_rate DECIMAL(5, 2) DEFAULT 0,
  tax_amount DECIMAL(10, 2),
  discount DECIMAL(10, 2) DEFAULT 0,
  total_amount DECIMAL(10, 2),
  paid_amount DECIMAL(10, 2) DEFAULT 0,
  status ENUM('Draft', 'Sent', 'Paid', 'Partial', 'Overdue', 'Cancelled') DEFAULT 'Draft',
  payment_method VARCHAR(50),
  notes TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (job_sheet_id) REFERENCES job_sheets(id),
  FOREIGN KEY (customer_id) REFERENCES customers(id),
  INDEX idx_invoice_number (invoice_number),
  INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================== PAYMENTS TABLE ====================
CREATE TABLE payments (
  id INT PRIMARY KEY AUTO_INCREMENT,
  payment_number VARCHAR(50) UNIQUE NOT NULL,
  invoice_id INT NOT NULL,
  customer_id INT NOT NULL,
  payment_date DATE NOT NULL,
  amount DECIMAL(10, 2) NOT NULL,
  payment_method ENUM('Cash', 'Check', 'Credit Card', 'Debit Card', 'Bank Transfer') DEFAULT 'Cash',
  reference_number VARCHAR(50),
  notes TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (invoice_id) REFERENCES invoices(id),
  FOREIGN KEY (customer_id) REFERENCES customers(id),
  INDEX idx_payment_number (payment_number),
  INDEX idx_payment_date (payment_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================== EXPENSES TABLE ====================
CREATE TABLE expenses (
  id INT PRIMARY KEY AUTO_INCREMENT,
  expense_number VARCHAR(50) UNIQUE NOT NULL,
  expense_date DATE NOT NULL,
  category VARCHAR(50),
  description TEXT,
  amount DECIMAL(10, 2) NOT NULL,
  expense_type ENUM('Equipment', 'Supplies', 'Maintenance', 'Utilities', 'Salary', 'Other') DEFAULT 'Other',
  approved_by INT,
  status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
  notes TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (approved_by) REFERENCES staff(id),
  INDEX idx_expense_date (expense_date),
  INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================== USERS TABLE ====================
CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(50) UNIQUE NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('Admin', 'Manager', 'Technician', 'Accountant', 'Customer Service', 'Staff') DEFAULT 'Staff',
  status ENUM('Active', 'Inactive', 'Suspended') DEFAULT 'Active',
  last_login DATETIME,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_username (username),
  INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================== AUDIT LOG TABLE ====================
CREATE TABLE audit_logs (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT,
  action VARCHAR(100) NOT NULL,
  table_name VARCHAR(50),
  record_id INT,
  old_values JSON,
  new_values JSON,
  ip_address VARCHAR(45),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  INDEX idx_user (user_id),
  INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
