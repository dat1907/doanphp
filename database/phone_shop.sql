-- ===============================
-- TẠO DATABASE
-- ===============================
CREATE DATABASE IF NOT EXISTS phone_store 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE phone_store;

-- ===============================
-- BẢNG USERS
-- ===============================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    email VARCHAR(100),
    password VARCHAR(255),
    is_admin TINYINT DEFAULT 0
);

-- ===============================
-- BẢNG CATEGORIES
-- ===============================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

-- Dữ liệu mẫu cho categories
INSERT INTO categories (id, name) VALUES
(1, 'Điện thoại iPhone'),
(2, 'Điện thoại Samsung'),
(3, 'Điện thoại Hãng khác');

-- ===============================
-- BẢNG PRODUCTS
-- ===============================
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255),
    category_id INT,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- ===============================
-- BẢNG CART (giỏ hàng tạm)
-- ===============================
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ===============================
-- BẢNG ORDERS (đơn hàng sau khi checkout)
-- ===============================
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(50) DEFAULT 'pending',
    total DECIMAL(10,2) DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- ===============================
-- BẢNG ORDER_ITEMS (chi tiết đơn hàng)
-- ===============================
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    qty INT,
    price DECIMAL(10,2),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ===============================
-- DỮ LIỆU MẪU
-- ===============================

-- iPhone (category_id = 1)
INSERT INTO products (name, description, price, stock, image, category_id) VALUES
('iPhone 17 Pro Max', 'Điện thoại Apple cao cấp nhất 2025', 34990000, 50, 'iphone17promax.jpg', 1),
('iPhone 16 Pro Max', 'Cấu hình mạnh mẽ, chip A18 Bionic', 30990000, 40, 'iphone16promax.jpg', 1),
('iPhone 15 Pro Max', 'Màn hình lớn 6.7 inch, pin trâu', 25990000, 30, 'iphone15promax.jpg', 1),
('iPhone 14 Pro Max', 'Phiên bản tiêu chuẩn, giá dễ tiếp cận', 22990000, 60, 'iphone14promax.jpg', 1),
('iPhone 13 Pro Max', 'Điện thoại cao cấp năm 2022', 28990000, 20, 'iphone13promax.jpg', 1),
('iPhone 12 Pro Max', 'Màn hình lớn, góc cạnh vuông sang trọng', 25990000, 25, 'iphone12promax.jpg', 1),
('iPhone 11 Pro Max', 'Màn hình lớn, pin bền bỉ', 21990000, 35, 'iphone11promax.jpg', 1),
('iPhone X', 'Thiết kế đột phá, camera ấn tượng', 19990000, 45, 'iphoneX.jpg', 1),
('iPhone SE 2022', 'Giá rẻ, nhỏ gọn, hiệu năng mạnh', 10990000, 70, 'iphonese2022.jpg', 1);

-- Samsung (category_id = 2)
INSERT INTO products (name, description, price, stock, image, category_id) VALUES
('Samsung Galaxy S25 Ultra', 'Flagship mạnh mẽ nhất 2025', 32990000, 40, 's25ultra.jpg', 2),
('Samsung Galaxy S24 Ultra', 'Hiệu năng cao, màn hình lớn', 25990000, 35, 's24ultra.jpg', 2),
('Samsung Galaxy S23 Ultra', 'Thiết kế nhỏ gọn, sang trọng', 22990000, 50, 's23ultra.jpg', 2),
('Samsung Galaxy Z Fold 5', 'Điện thoại gập cao cấp', 39990000, 20, 'zfold5.jpg', 2),
('Samsung Galaxy Z Flip 7', 'Thiết kế gập thời trang', 25990000, 30, 'zflip7.jpg', 2),
('Samsung Galaxy A54', 'Tầm trung bán chạy nhất', 9990000, 80, 'a54.jpg', 2),
('Samsung Galaxy A34', 'Giá rẻ, hiệu năng ổn định', 7990000, 90, 'a34.jpg', 2),
('Samsung Galaxy M14', 'Dung lượng pin lớn', 4990000, 100, 'm14.jpg', 2),
('Samsung Galaxy S22 Ultra', 'Flagship 2022 vẫn mạnh mẽ', 24990000, 25, 's22ultra.jpg', 2),
('Samsung Galaxy S21 FE', 'Giá tốt, hiệu năng mạnh', 14990000, 40, 's21fe.jpg', 2);

-- Hãng khác (category_id = 3)
INSERT INTO products (name, description, price, stock, image, category_id) VALUES
('Xiaomi 13T', 'Cấu hình mạnh, camera Leica', 12990000, 60, 'xiaomi13t.jpg', 3),
('Xiaomi Redmi Note 12 Pro', 'Điện thoại tầm trung đáng mua', 7990000, 90, 'redmi12pro.jpg', 3),
('Xiaomi 12T Pro', 'Hiệu năng mạnh mẽ, chip Snapdragon', 11990000, 50, 'xiaomi12tpro.jpg', 3),
('OPPO Reno10 Pro+', 'Điện thoại chụp ảnh đẹp', 16990000, 35, 'reno10pro.jpg', 3),
('OPPO Find N2 Flip', 'Điện thoại gập giá tốt', 19990000, 25, 'findn2flip.jpg', 3),
('OPPO A78', 'Pin trâu, giá rẻ', 5990000, 70, 'oppoa78.jpg', 3),
('Vivo V27e', 'Thiết kế đẹp, camera ấn tượng', 7990000, 50, 'vivov27e.jpg', 3),
('Realme 11 Pro+', 'Pin lớn, màn hình đẹp', 10990000, 40, 'realme11pro.jpg', 3),
('Nokia G22', 'Pin bền, giá rẻ', 3990000, 80, 'nokiag22.jpg', 3),
('Asus ROG Phone 7', 'Điện thoại gaming cao cấp', 23990000, 15, 'rogphone7.jpg', 3);
