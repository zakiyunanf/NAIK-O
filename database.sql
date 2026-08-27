CREATE DATABASE naik_o;
USE naik_o;

CREATE TABLE driver (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(255)
);

INSERT INTO driver (nama,email,password)
VALUES ('Driver NAIK O','driver@gmail.com','123456');

CREATE TABLE orderan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pelanggan VARCHAR(100),
    jemput VARCHAR(255),
    tujuan VARCHAR(255),
    harga INT,
    jarak_km INT,
    status VARCHAR(30) DEFAULT 'tersedia'
);

INSERT INTO orderan (nama_pelanggan,jemput,tujuan,harga) VALUES
('Andi','Alun-Alun Kota','Terminal Kota',15000),
('Budi','Pasar Baru','Stasiun Kota',12000),
('Siti','Kampus','Mall Kota',18000);
