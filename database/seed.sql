SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

USE web_php_lab05_bookstore;

INSERT INTO users (name, email, password_hash, role) VALUES
('Admin User', 'admin@bookstore.com', '$2y$10$examplehashadmin', 'admin'),
('Sales Staff', 'sales@bookstore.com', '$2y$10$examplehashstaff', 'staff');

INSERT INTO customers (name, email, phone, status) VALUES
('Nguyễn Văn A', 'nguyenvana@email.com', '0909000001', 'new'),
('Trần Thị B', 'tranthib@email.com', '0909000002', 'contacted'),
('Lê Văn C', 'levanc@email.com', '0909000003', 'qualified'),
('Phạm Thị D', 'phamthid@email.com', '0909000004', 'lost'),
('Hoàng Văn E', 'hoangvane@email.com', '0909000005', 'new'),
('Vũ Thị F', 'vuthif@email.com', '0909000006', 'contacted'),
('Đặng Văn G', 'dangvang@email.com', '0909000007', 'qualified'),
('Bùi Thị H', 'buithih@email.com', '0909000008', 'new'),
('Ngô Văn I', 'ngovani@email.com', '0909000009', 'contacted'),
('Dương Thị K', 'duongthik@email.com', '0909000010', 'qualified'),
('Lý Văn L', 'lyvanl@email.com', '0909000011', 'lost'),
('Mai Thị M', 'maithim@email.com', '0909000012', 'new'),
('Phan Văn N', 'phanvann@email.com', '0909000013', 'contacted'),
('Trương Thị O', 'truongthio@email.com', '0909000014', 'qualified'),
('Đỗ Văn P', 'dovanp@email.com', '0909000015', 'new');

INSERT INTO orders (order_code, customer_name, customer_email, total_amount, status) VALUES
('ORD-2026-0001', 'Nguyễn Văn A', 'nguyenvana@email.com', 2500000, 'pending'),
('ORD-2026-0002', 'Trần Thị B', 'tranthib@email.com', 850000, 'paid'),
('ORD-2026-0003', 'Lê Văn C', 'levanc@email.com', 1200000, 'cancelled'),
('ORD-2026-0004', 'Phạm Thị D', 'phamthid@email.com', 3500000, 'shipped'),
('ORD-2026-0005', 'Hoàng Văn E', 'hoangvane@email.com', 500000, 'pending'),
('ORD-2026-0006', 'Vũ Thị F', 'vuthif@email.com', 1800000, 'paid'),
('ORD-2026-0007', 'Đặng Văn G', 'dangvang@email.com', 4200000, 'shipped'),
('ORD-2026-0008', 'Bùi Thị H', 'buithih@email.com', 950000, 'pending'),
('ORD-2026-0009', 'Ngô Văn I', 'ngovani@email.com', 2100000, 'paid'),
('ORD-2026-0010', 'Dương Thị K', 'duongthik@email.com', 5600000, 'shipped'),
('ORD-2026-0011', 'Lý Văn L', 'lyvanl@email.com', 300000, 'cancelled'),
('ORD-2026-0012', 'Mai Thị M', 'maithim@email.com', 1450000, 'pending'),
('ORD-2026-0013', 'Phan Văn N', 'phanvann@email.com', 780000, 'paid'),
('ORD-2026-0014', 'Trương Thị O', 'truongthio@email.com', 6800000, 'shipped'),
('ORD-2026-0015', 'Đỗ Văn P', 'dovanp@email.com', 1100000, 'pending');
