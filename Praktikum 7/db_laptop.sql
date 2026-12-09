CREATE DATABASE toko_laptop
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
    
 USE toko_laptop;
 
 CREATE TABLE laptop (
    id INT AUTO_INCREMENT PRIMARY KEY,
    merek VARCHAR(100) NOT NULL,
    model VARCHAR(100) NOT NULL,
    processor VARCHAR(100) NOT NULL,
    ram INT NOT NULL,
    penyimpanan INT NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    tahun YEAR NOT NULL
);

INSERT INTO laptop (merek, model, processor, ram, penyimpanan, harga, tahun)
VALUES
('ASUS', 'VivoBook 14', 'Intel Core i5', 8, 512, 8500000, 2023),

('Lenovo', 'IdeaPad Slim 3', 'AMD Ryzen 5', 16, 512, 9200000, 2024),

('Acer', 'Aspire 5', 'Intel Core i7', 16, 1000, 12500000, 2024),

('HP', 'Pavilion 15', 'Intel Core i5', 8, 512, 9800000, 2022),

('Apple', 'MacBook Air M2', 'Apple M2', 8, 256, 15500000, 2023);

