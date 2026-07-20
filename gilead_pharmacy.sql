-- ============================================================
-- GILEAD PHARMACY DATABASE
-- Phase 7: Physical Database Implementation & Population
-- Shared-hosting version: no DROP/CREATE DATABASE or USE statement.
-- Import this directly into the database your host already created
-- for you (if0_42449238_gilead on InfinityFree).
-- ============================================================

-- ============================================================
-- DDL: TABLE CREATION
-- ============================================================

CREATE TABLE Category (
    CategoryID      INT AUTO_INCREMENT PRIMARY KEY,
    CategoryName    VARCHAR(50) NOT NULL UNIQUE,
    Description     VARCHAR(255) NULL
);

CREATE TABLE Supplier (
    SupplierID      INT AUTO_INCREMENT PRIMARY KEY,
    SupplierName    VARCHAR(100) NOT NULL,
    ContactPerson   VARCHAR(100) NULL,
    Phone           VARCHAR(20) NOT NULL,
    Email           VARCHAR(100) NULL UNIQUE,
    Address         VARCHAR(255) NULL
);

CREATE TABLE Medicine (
    MedicineID          INT AUTO_INCREMENT PRIMARY KEY,
    MedicineName        VARCHAR(100) NOT NULL,
    CategoryID          INT NOT NULL,
    SupplierID          INT NOT NULL,
    BatchNumber         VARCHAR(50) NOT NULL,
    PurchasePrice       DECIMAL(10,2) NOT NULL,
    SellingPrice        DECIMAL(10,2) NOT NULL,
    StockQuantity       INT NOT NULL DEFAULT 0,
    ManufacturingDate   DATE NOT NULL,
    ExpiryDate          DATE NOT NULL,
    CONSTRAINT fk_medicine_category FOREIGN KEY (CategoryID) REFERENCES Category(CategoryID),
    CONSTRAINT fk_medicine_supplier FOREIGN KEY (SupplierID) REFERENCES Supplier(SupplierID),
    CONSTRAINT chk_purchase_price CHECK (PurchasePrice > 0),
    CONSTRAINT chk_selling_price CHECK (SellingPrice > 0),
    CONSTRAINT chk_stock_qty CHECK (StockQuantity >= 0),
    CONSTRAINT chk_expiry_after_mfg CHECK (ExpiryDate > ManufacturingDate)
);

CREATE TABLE Customer (
    CustomerID      INT AUTO_INCREMENT PRIMARY KEY,
    FirstName       VARCHAR(50) NOT NULL,
    LastName        VARCHAR(50) NOT NULL,
    Phone           VARCHAR(20) NOT NULL UNIQUE,
    Address         VARCHAR(255) NULL
);

CREATE TABLE Staff (
    StaffID         INT AUTO_INCREMENT PRIMARY KEY,
    FirstName       VARCHAR(50) NOT NULL,
    LastName        VARCHAR(50) NOT NULL,
    Position        VARCHAR(30) NOT NULL,
    Phone           VARCHAR(20) NOT NULL,
    Email           VARCHAR(100) NULL UNIQUE,
    HireDate        DATE NOT NULL DEFAULT (CURRENT_DATE),
    CONSTRAINT chk_position CHECK (Position IN ('Pharmacist','Cashier','Manager'))
);

CREATE TABLE Users (
    UserID          INT AUTO_INCREMENT PRIMARY KEY,
    FullName        VARCHAR(100) NOT NULL,
    Username        VARCHAR(50) NOT NULL UNIQUE,
    PasswordHash    VARCHAR(255) NOT NULL,
    Role            VARCHAR(30) NOT NULL DEFAULT 'Admin',
    CreatedAt       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE Sales (
    SaleID          INT AUTO_INCREMENT PRIMARY KEY,
    CustomerID      INT NULL,
    StaffID         INT NOT NULL,
    SaleDate        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    TotalAmount     DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    CONSTRAINT fk_sales_customer FOREIGN KEY (CustomerID) REFERENCES Customer(CustomerID),
    CONSTRAINT fk_sales_staff FOREIGN KEY (StaffID) REFERENCES Staff(StaffID),
    CONSTRAINT chk_total_amount CHECK (TotalAmount >= 0)
);

CREATE TABLE SaleItems (
    SaleItemID      INT AUTO_INCREMENT PRIMARY KEY,
    SaleID          INT NOT NULL,
    MedicineID      INT NOT NULL,
    Quantity        INT NOT NULL,
    UnitPrice       DECIMAL(10,2) NOT NULL,
    SubTotal        DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_saleitems_sale FOREIGN KEY (SaleID) REFERENCES Sales(SaleID) ON DELETE CASCADE,
    CONSTRAINT fk_saleitems_medicine FOREIGN KEY (MedicineID) REFERENCES Medicine(MedicineID),
    CONSTRAINT chk_quantity CHECK (Quantity > 0),
    CONSTRAINT chk_unit_price CHECK (UnitPrice > 0),
    CONSTRAINT chk_subtotal CHECK (SubTotal >= 0)
);

-- ============================================================
-- DML: MOCK DATA POPULATION
-- ============================================================

INSERT INTO Category (CategoryName, Description) VALUES
('Analgesics', 'Pain relief medication'),
('Antibiotics', 'Bacterial infection treatment'),
('Vitamins', 'Nutritional supplements'),
('Antimalarials', 'Malaria treatment'),
('Cold & Flu', 'Cough, cold and flu remedies');

INSERT INTO Supplier (SupplierName, ContactPerson, Phone, Email, Address) VALUES
('Ernest Chemists Ltd', 'Kojo Mensah', '0302123456', 'sales@ernestchemists.com', 'Accra, Ghana'),
('Kinapharma Ltd', 'Ama Serwaa', '0244556677', 'orders@kinapharma.com', 'Tema, Ghana'),
('DannexAyrton Starwin', 'Yaw Boateng', '0208899001', 'info@dannexayrton.com', 'Kumasi, Ghana');

INSERT INTO Medicine (MedicineName, CategoryID, SupplierID, BatchNumber, PurchasePrice, SellingPrice, StockQuantity, ManufacturingDate, ExpiryDate) VALUES
('Paracetamol 500mg', 1, 1, 'BN-2024-101', 2.50, 5.00, 200, '2024-01-15', '2027-01-15'),
('Amoxicillin 250mg', 2, 2, 'BN-2024-202', 8.00, 15.00, 120, '2024-03-10', '2026-09-10'),
('Vitamin C 1000mg', 3, 1, 'BN-2024-303', 3.00, 7.50, 150, '2024-02-01', '2027-02-01'),
('Coartem (Artemether/Lumefantrine)', 4, 3, 'BN-2024-404', 12.00, 20.00, 80, '2024-05-05', '2026-11-05'),
('Ibuprofen 400mg', 1, 2, 'BN-2024-505', 3.50, 6.50, 100, '2024-01-20', '2026-07-20'),
('Piriton Syrup', 5, 3, 'BN-2024-606', 6.00, 11.00, 60, '2024-04-12', '2026-04-12');

INSERT INTO Customer (FirstName, LastName, Phone, Address) VALUES
('Kwame', 'Asante', '0551234567', 'East Legon, Accra'),
('Abena', 'Owusu', '0247654321', 'Adenta, Accra'),
('Kojo', 'Appiah', '0209988776', 'Ashaiman, Tema');

INSERT INTO Staff (FirstName, LastName, Position, Phone, Email, HireDate) VALUES
('Efua', 'Darko', 'Pharmacist', '0244112233', 'efua.darko@gileadpharmacy.com', '2022-06-01'),
('Kofi', 'Mensah', 'Cashier', '0209871234', 'kofi.mensah@gileadpharmacy.com', '2023-02-15'),
('Adjoa', 'Boateng', 'Manager', '0551122334', 'adjoa.boateng@gileadpharmacy.com', '2021-11-10');

INSERT INTO Users (FullName, Username, PasswordHash, Role) VALUES
('System Administrator', 'admin', '$2y$10$AmMNeESslocVjCH54dG6/.ErwL3pVXnVy0MogfS22GRcXwl7e.Qye', 'Admin');

INSERT INTO Sales (CustomerID, StaffID, SaleDate, TotalAmount) VALUES
(1, 2, '2026-07-10 09:30:00', 17.50),
(2, 1, '2026-07-11 14:05:00', 20.00),
(3, 2, '2026-07-12 16:45:00', 13.00);

INSERT INTO SaleItems (SaleID, MedicineID, Quantity, UnitPrice, SubTotal) VALUES
(1, 1, 2, 5.00, 10.00),
(1, 3, 1, 7.50, 7.50),
(2, 4, 1, 20.00, 20.00),
(3, 5, 2, 6.50, 13.00);

-- Keep stock consistent with the sales recorded above
UPDATE Medicine SET StockQuantity = StockQuantity - 2 WHERE MedicineID = 1;
UPDATE Medicine SET StockQuantity = StockQuantity - 1 WHERE MedicineID = 3;
UPDATE Medicine SET StockQuantity = StockQuantity - 1 WHERE MedicineID = 4;
UPDATE Medicine SET StockQuantity = StockQuantity - 2 WHERE MedicineID = 5;

-- ============================================================
-- SAMPLE REPORTING QUERIES (Phase 1 reporting requirements)
-- ============================================================

-- Low stock medicines (threshold: 50 units)
-- SELECT MedicineName, StockQuantity FROM Medicine WHERE StockQuantity < 50;

-- Expired / soon-to-expire medicines
-- SELECT MedicineName, ExpiryDate FROM Medicine WHERE ExpiryDate <= CURDATE() + INTERVAL 90 DAY;

-- Daily sales total
-- SELECT DATE(SaleDate) AS SaleDay, SUM(TotalAmount) AS DailyTotal FROM Sales GROUP BY DATE(SaleDate);

-- Best-selling medicines
-- SELECT m.MedicineName, SUM(si.Quantity) AS TotalSold
-- FROM SaleItems si JOIN Medicine m ON si.MedicineID = m.MedicineID
-- GROUP BY m.MedicineName ORDER BY TotalSold DESC;
