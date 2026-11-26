-- Online Women's Tailoring & Fashion | 224012916
CREATE DATABASE IF NOT EXISTS tailor_fashion CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tailor_fashion;

DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS tailors;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  user_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50)  NOT NULL UNIQUE,
  email         VARCHAR(120) NOT NULL UNIQUE,
  photo         VARCHAR(255) NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','staff') NOT NULL DEFAULT 'staff',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE tailors (
  tailor_id  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name  VARCHAR(100) NOT NULL,
  phone      VARCHAR(20)  NOT NULL,
  specialty  VARCHAR(100) NULL,
  photo      VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE customers (
  customer_id  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name    VARCHAR(100) NOT NULL,
  phone        VARCHAR(20)  NOT NULL,
  photo        VARCHAR(255) NULL,
  measurements TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE orders (
  order_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_id  INT UNSIGNED NOT NULL,
  tailor_id    INT UNSIGNED NOT NULL,
  garment_type VARCHAR(80)  NOT NULL,
  amount       DECIMAL(10,2) NOT NULL CHECK (amount >= 0),
  due_date     DATE NOT NULL,
  photo        VARCHAR(255) NULL,
  status       ENUM('pending','in_progress','ready','delivered','cancelled') NOT NULL DEFAULT 'pending',
  CONSTRAINT fk_orders_customer FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE RESTRICT,
  CONSTRAINT fk_orders_tailor   FOREIGN KEY (tailor_id)   REFERENCES tailors(tailor_id)   ON DELETE RESTRICT,
  INDEX idx_orders_status (status),
  INDEX idx_orders_due (due_date)
) ENGINE=InnoDB;
