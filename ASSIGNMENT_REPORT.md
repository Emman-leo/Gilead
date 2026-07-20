# Gilead Pharmacy Database Assignment Report

## 1. Business Requirements Specification

Selected organization: Gilead Pharmacy, a local pharmacy operating in Accra, Ghana.

The proposed database must support day-to-day pharmacy operations such as tracking medicines, suppliers, customers, staff, and sales. The system should help the business manage inventory, record sales, and monitor stock levels. Business rules include:

- Each medicine must belong to one category and be supplied by one supplier.
- Stock quantity must never be negative.
- Selling price and purchase price must be greater than zero.
- Expiry date must be later than manufacturing date.
- Each category name must be unique.
- Each sale must be recorded by a staff member and may optionally be linked to a customer.
- Every sale item must reference an existing medicine and sale.

## 2. Entity Types and Attributes

### Category
- CategoryID (PK)
- CategoryName
- Description

### Supplier
- SupplierID (PK)
- SupplierName
- ContactPerson
- Phone
- Email
- Address

### Medicine
- MedicineID (PK)
- MedicineName
- CategoryID (FK)
- SupplierID (FK)
- BatchNumber
- PurchasePrice
- SellingPrice
- StockQuantity
- ManufacturingDate
- ExpiryDate

### Customer
- CustomerID (PK)
- FirstName
- LastName
- Phone
- Address

### Staff
- StaffID (PK)
- FirstName
- LastName
- Position
- Phone
- Email
- HireDate

### Sales
- SaleID (PK)
- CustomerID (FK)
- StaffID (FK)
- SaleDate
- TotalAmount

### SaleItems
- SaleItemID (PK)
- SaleID (FK)
- MedicineID (FK)
- Quantity
- UnitPrice
- SubTotal

## 3. Data Integrity and Constraints

| Table | Attribute | Data Type | Constraints |
|---|---|---|---|
| Category | CategoryID | INT | PK, AUTO_INCREMENT |
| Category | CategoryName | VARCHAR(50) | NOT NULL, UNIQUE |
| Category | Description | VARCHAR(255) | NULL |
| Supplier | SupplierID | INT | PK, AUTO_INCREMENT |
| Supplier | SupplierName | VARCHAR(100) | NOT NULL |
| Supplier | Phone | VARCHAR(20) | NOT NULL |
| Supplier | Email | VARCHAR(100) | NULL, UNIQUE |
| Medicine | MedicineID | INT | PK, AUTO_INCREMENT |
| Medicine | MedicineName | VARCHAR(100) | NOT NULL |
| Medicine | CategoryID | INT | NOT NULL, FK -> Category(CategoryID) |
| Medicine | SupplierID | INT | NOT NULL, FK -> Supplier(SupplierID) |
| Medicine | BatchNumber | VARCHAR(50) | NOT NULL |
| Medicine | PurchasePrice | DECIMAL(10,2) | NOT NULL, CHECK > 0 |
| Medicine | SellingPrice | DECIMAL(10,2) | NOT NULL, CHECK > 0 |
| Medicine | StockQuantity | INT | NOT NULL, DEFAULT 0, CHECK >= 0 |
| Medicine | ManufacturingDate | DATE | NOT NULL |
| Medicine | ExpiryDate | DATE | NOT NULL, CHECK > ManufacturingDate |
| Customer | CustomerID | INT | PK, AUTO_INCREMENT |
| Customer | Phone | VARCHAR(20) | NOT NULL, UNIQUE |
| Staff | StaffID | INT | PK, AUTO_INCREMENT |
| Staff | Position | VARCHAR(30) | NOT NULL, CHECK IN ('Pharmacist','Cashier','Manager') |
| Sales | SaleID | INT | PK, AUTO_INCREMENT |
| Sales | CustomerID | INT | FK -> Customer(CustomerID), NULL allowed |
| Sales | StaffID | INT | NOT NULL, FK -> Staff(StaffID) |
| Sales | TotalAmount | DECIMAL(10,2) | NOT NULL, DEFAULT 0.00, CHECK >= 0 |
| SaleItems | SaleItemID | INT | PK, AUTO_INCREMENT |
| SaleItems | SaleID | INT | NOT NULL, FK -> Sales(SaleID) |
| SaleItems | MedicineID | INT | NOT NULL, FK -> Medicine(MedicineID) |
| SaleItems | Quantity | INT | NOT NULL, CHECK > 0 |
| SaleItems | UnitPrice | DECIMAL(10,2) | NOT NULL, CHECK > 0 |
| SaleItems | SubTotal | DECIMAL(10,2) | NOT NULL, CHECK >= 0 |

## 4. Isolated Entity Type Schema Diagram

```mermaid
flowchart TD
    C[Category]
    S[Supplier]
    M[Medicine]
    CU[Customer]
    ST[Staff]
    SA[Sales]
    SI[SaleItems]
```

## 5. Conceptual ER Diagram

```mermaid
erDiagram
    CATEGORY ||--o{ MEDICINE : classifies
    SUPPLIER ||--o{ MEDICINE : supplies
    CUSTOMER ||--o{ SALES : makes
    STAFF ||--o{ SALES : records
    SALES ||--o{ SALEITEMS : contains
    MEDICINE ||--o{ SALEITEMS : appears_in
```

## 6. Logical Relational Schema Diagram

```mermaid
flowchart LR
    Category[Category(CategoryID)] --> Medicine[Medicine(CategoryID)]
    Supplier[Supplier(SupplierID)] --> Medicine[Medicine(SupplierID)]
    Customer[Customer(CustomerID)] --> Sales[Sales(CustomerID)]
    Staff[Staff(StaffID)] --> Sales[Sales(StaffID)]
    Sales[Sales(SaleID)] --> SaleItems[SaleItems(SaleID)]
    Medicine[Medicine(MedicineID)] --> SaleItems[SaleItems(MedicineID)]
```

## 7. Physical Database Implementation and Population

The DDL and DML scripts are stored in [./gilead_pharmacy.sql](./gilead_pharmacy.sql).

This file creates the database tables and inserts mock data for categories, suppliers, medicines, customers, staff, sales, and sale items.

## 8. Web Interface Integration

The PHP interface is implemented in:
- [index.php](index.php) for dynamic inventory retrieval
- [add_medicine.php](add_medicine.php) for inserting new medicine records
- [db.php](db.php) for database connection

The web app supports:
- Data retrieval through the inventory dashboard
- Data entry through a medicine form
- Secure prepared statements for insert operations
