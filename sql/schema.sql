CREATE DATABASE IF NOT EXISTS casa_de_purificacion CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE casa_de_purificacion;

CREATE TABLE IF NOT EXISTS professionals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  phone VARCHAR(40) NOT NULL,
  created_at DATETIME NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS patients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  phone VARCHAR(40) NOT NULL,
  created_at DATETIME NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  professional_id INT NOT NULL,
  patient_id INT NOT NULL,
  status VARCHAR(30) NOT NULL,
  payment_ref VARCHAR(80) NOT NULL,
  access_token VARCHAR(80) NOT NULL,
  paid_at DATETIME NULL,
  access_granted_at DATETIME NULL,
  created_at DATETIME NOT NULL,
  FOREIGN KEY (professional_id) REFERENCES professionals(id),
  FOREIGN KEY (patient_id) REFERENCES patients(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  appointment_id INT NOT NULL,
  epayco_ref VARCHAR(80) NOT NULL,
  amount INT NOT NULL,
  currency VARCHAR(10) NOT NULL,
  status VARCHAR(30) NOT NULL,
  payload LONGTEXT NULL,
  created_at DATETIME NOT NULL,
  FOREIGN KEY (appointment_id) REFERENCES appointments(id)
) ENGINE=InnoDB;
