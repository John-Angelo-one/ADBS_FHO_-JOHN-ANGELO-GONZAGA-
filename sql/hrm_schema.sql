USE hrm_database;

CREATE TABLE roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE
);

INSERT INTO roles (name) VALUES ('employee'), ('hr_staff'), ('hr_head');

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  user_email VARCHAR(255),
  role_id INT NOT NULL,
  employee_id INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(id)
);

CREATE TABLE employees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_code VARCHAR(30) UNIQUE,
  surname VARCHAR(100) NOT NULL,
  given_name VARCHAR(100) NOT NULL,
  middle_name VARCHAR(100),
  name_extension VARCHAR(20),
  birth_date DATE,
  birth_place VARCHAR(255),
  sex ENUM('Male','Female','Other') DEFAULT 'Not Applicable',
  civil_status VARCHAR(50) DEFAULT 'Not Applicable',
  citizenship VARCHAR(50) DEFAULT 'Not Applicable',
  height_cm DECIMAL(5,2) DEFAULT NULL,
  weight_kg DECIMAL(6,2) DEFAULT NULL,
  blood_type VARCHAR(5) DEFAULT 'Not Applicable',
  gsis_id VARCHAR(50) DEFAULT 'Not Applicable',
  philhealth_id VARCHAR(50) DEFAULT 'Not Applicable',
  sss_id VARCHAR(50) DEFAULT 'Not Applicable',
  hdmf_id VARCHAR(50) DEFAULT 'Not Applicable',
  tin VARCHAR(50) DEFAULT 'Not Applicable',
  residential_address TEXT DEFAULT 'Not Applicable',
  permanent_address TEXT DEFAULT 'Not Applicable',
  telephone_no VARCHAR(50) DEFAULT 'Not Applicable',
  mobile_no VARCHAR(50) DEFAULT 'Not Applicable',
  email VARCHAR(255) DEFAULT 'Not Applicable',
  agency_employee_no VARCHAR(50) DEFAULT 'Not Applicable',
  position_title VARCHAR(255) DEFAULT 'Not Applicable',
  department VARCHAR(255) DEFAULT 'Not Applicable',
  date_appointed DATE DEFAULT NULL,
  civil_service_eligibility TEXT DEFAULT 'Not Applicable',
  educational_attainment JSON DEFAULT NULL,
  voluntary_work JSON DEFAULT NULL,
  trainings_attended JSON DEFAULT NULL,
  recognitions JSON DEFAULT NULL,
  skills JSON DEFAULT NULL,
  membership JSON DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE work_experience (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_id INT NOT NULL,
  start_date DATE,
  end_date DATE,
  position_title VARCHAR(255) DEFAULT 'Not Applicable',
  department VARCHAR(255) DEFAULT 'Not Applicable',
  monthly_salary VARCHAR(50) DEFAULT 'Not Applicable',
  salary_grade VARCHAR(20) DEFAULT 'Not Applicable',
  appointment_status VARCHAR(100) DEFAULT 'Not Applicable',
  gov_service VARCHAR(100) DEFAULT 'Not Applicable',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);

CREATE TABLE activity_log (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  action VARCHAR(20) NOT NULL,
  table_name VARCHAR(100) NOT NULL,
  record_id VARCHAR(100) NOT NULL,
  old_data JSON DEFAULT NULL,
  new_data JSON DEFAULT NULL,
  timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  ip_address VARCHAR(45) DEFAULT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE INDEX idx_employees_department ON employees(department);
CREATE INDEX idx_employees_position ON employees(position_title);
