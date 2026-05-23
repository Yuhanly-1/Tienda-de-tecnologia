CREATE DATABASE IF NOT EXISTS LOGIN_Y_REGISTRO;
USE LOGIN_Y_REGISTRO;

CREATE TABLE IF NOT EXISTS Usuario (
    UserID INT AUTO_INCREMENT PRIMARY KEY,
    Username VARCHAR(50) NOT NULL,
    Password VARCHAR(255) NOT NULL,
    Email VARCHAR(255) UNIQUE NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    Role VARCHAR(50) NOT NULL
);
CREATE TABLE IF NOT EXISTS Users (
    UserID INT AUTO_INCREMENT PRIMARY KEY,
    Username VARCHAR(50) NOT NULL,
    Password VARCHAR(255) NOT NULL,
    Role VARCHAR(50) NOT NULL
);

INSERT INTO Users (Username, Password, Role) VALUES 
('Yuhanlyacevedo@gmail.com', '14YUNaLY6', 'C');
INSERT INTO Users (Username, Password, Role) VALUES 
('Yuhanlyacevedo1@gmail.com', 'YUNaLY', 'N');
INSERT INTO Users (Username, Password, Role) VALUES 
('Yuhanlyacevedo75@gmail.com', '14YUNaLY6', 'A');

CREATE TABLE IF NOT EXISTS productos (
    id_producto INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    precio DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL,
    ram VARCHAR(20),
    disco_duro_tipo VARCHAR(20),
    disco_duro_espacio VARCHAR(20),
    procesador VARCHAR(50),
    grafica VARCHAR(50),
    categoria VARCHAR(50),
    imagen_url VARCHAR(255)
);


CREATE TABLE IF NOT EXISTS reservaciones (
    id_reservacion INT AUTO_INCREMENT PRIMARY KEY,
    UserID INT,
    id_producto INT,
    fecha_reservacion DATE,
    fecha_expiracion DATE,
    FOREIGN KEY (UserID) REFERENCES Usuario(UserID),
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
);

select * from Usuarios




CREATE TABLE IF NOT EXISTS Empleados (
    EmpleadoID INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(100) NOT NULL,
    Apellido VARCHAR(100) NOT NULL,
    Email VARCHAR(255) UNIQUE NOT NULL,
    Cargo VARCHAR(100)
);


CREATE TABLE IF NOT EXISTS clientes (
    id_cliente INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    direccion VARCHAR(255),
    telefono VARCHAR(15)
);


CREATE TABLE IF NOT EXISTS proveedores (
    id_proveedor INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    direccion VARCHAR(255),
    telefono VARCHAR(15)
);


CREATE TABLE IF NOT EXISTS ventas (
    id_venta INT PRIMARY KEY AUTO_INCREMENT,
    id_cliente INT,
    id_producto INT,
    cantidad INT,
    fecha_venta DATE,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente),
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
);

CREATE TABLE IF NOT EXISTS compras (
    id_compra INT PRIMARY KEY AUTO_INCREMENT,
    id_producto INT,
    id_proveedor INT,
    cantidad INT,
    fecha_compra DATE,
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto),
    FOREIGN KEY (id_proveedor) REFERENCES proveedores(id_proveedor)
)




SELECT * FROM productos WHERE categoria = 'computadora';
SELECT * FROM productos WHERE categoria = 'Audifonos';
SELECT * FROM productos WHERE categoria = 'Mouse';
SELECT * FROM productos WHERE categoria = 'Teclados';

INSERT INTO productos (nombre, precio, stock, imagen_url, categoria, ram, disco_duro_tipo, disco_duro_espacio, procesador, grafica) 
VALUES ('Dell Latitude 7490 14', 21570, 3, 'https://images.pcliquidations.com/images/isaac/135/135194.jpg', 'computadora', '8GB', 'SSD', '256GB', 'Intel Core i5', 'Intel UHD Graphics');


INSERT INTO productos (nombre, precio, stock, imagen_url, categoria, ram, disco_duro_tipo, disco_duro_espacio, procesador, grafica) 
VALUES ('Dell Vostro 3520 Business', 65666, 2, 'https://gds.jo/image/cache/catalog/Dell/vostro-3500/3520-i7/Dell-Vostro-3520-12th-Gen-B-1200x1200.jpg', 'computadora', '16GB', 'SSD', '512GB', 'Intel Core i7', 'Intel Iris Xe Graphics');

INSERT INTO productos (nombre, precio, stock, imagen_url, categoria, ram, disco_duro_tipo, disco_duro_espacio, procesador, grafica) 
VALUES ('Dell XPS 13 9310 Touchscreen', 48199, 2, 'https://th.bing.com/th/id/OIP.BhFikmpX5X6Y4_EE1LmKcQHaEX?rs=1&pid=ImgDetMain', 'computadora', '16GB', 'SSD', '1TB', 'Intel Core i7', 'Intel Iris Xe Graphics');

INSERT INTO productos (nombre, precio, stock, imagen_url, categoria, ram, disco_duro_tipo, disco_duro_espacio, procesador, grafica) 
VALUES ('DELL Latitude 3000', 24173, 1, 'https://pisces.bbystatic.com/image2/BestBuy_US/images/products/6412/6412741cv24d.jpg', 'computadora', '8GB', 'HDD', '500GB', 'Intel Core i3', 'Intel UHD Graphics');

INSERT INTO productos (nombre, precio, stock, imagen_url, categoria, ram, disco_duro_tipo, disco_duro_espacio, procesador, grafica) 
VALUES ('Dell 2023 Newest Inspiron Touchscreen', 40779, 3, 'https://th.bing.com/th/id/OIP.qzKiaZnSd6et9bZs5PvJDQHaHa?w=183&h=183&c=7&r=0&o=5&pid=1.7', 'computadora', '12GB', 'SSD', '512GB', 'Intel Core i5', 'Intel Iris Xe Graphics');


INSERT INTO productos (nombre, precio, stock, imagen_url, categoria, ram, disco_duro_tipo, disco_duro_espacio, procesador, grafica) 
VALUES ('Lenovo IdeaPad Gaming', 61782.00, 2, 'https://th.bing.com/th/id/OIP.bqsqgwLzxCP5Cc0qOvEGeAHaFj?w=255&h=191&c=7&r=0&o=5&pid=1.7', 'computadora', '16GB', 'SSD', '512GB', 'AMD Ryzen 7', 'NVIDIA GeForce GTX 1650');

INSERT INTO productos (nombre, precio, stock, imagen_url, categoria, ram, disco_duro_tipo, disco_duro_espacio, procesador, grafica) 
VALUES ('Lenovo Legion 5 Gaming', 75300, 1, 'https://th.bing.com/th/id/OIP.vLbjvTQwSQWhLOlz3WOfFgHaHa?w=187&h=187&c=7&r=0&o=5&pid=1.7', 'computadora', '16GB', 'SSD', '1TB', 'AMD Ryzen 7', 'NVIDIA GeForce RTX 3060');

INSERT INTO productos (nombre, precio, stock, imagen_url, categoria, ram, disco_duro_tipo, disco_duro_espacio, procesador, grafica) 
VALUES ('ThinkPad X1 Carbon', 58016.00, 1, 'https://cf.shopee.ph/file/01f051a8a5ba3d458b6b6f2f6bc1a91e', 'computadora', '16GB', 'SSD', '1TB', 'Intel Core i7', 'Intel UHD Graphics');



INSERT INTO productos (nombre, precio, stock, imagen_url, categoria) 
VALUES ('Sony WH-1000XM4 Wireless Noise-Cancelling Headphones', 1373.96, 0, 'https://th.bing.com/th/id/OIP.zYL9rxkCyKVTi0CGoADCqwHaD4?rs=1&pid=ImgDetMain', 'Audifonos');

INSERT INTO productos (nombre, precio, stock, imagen_url, categoria) 
VALUES ('Sony WH-1000XM3 Wireless Noise-Cancelling Headphones', 1648.45, 0, 'https://th.bing.com/th/id/R.7642217a3e254cb986590b12d4b45f3e?rik=l2VX2zaSBNxhuQ&pid=ImgRaw&r=0', 'Audifonos');

INSERT INTO productos (nombre, precio, stock, imagen_url, categoria) 
VALUES ('Sony WH-CH710N Wireless Noise-Cancelling Headphones', 1835.69, 0, 'https://www.bhphotovideo.com/images/images1000x1000/sony_whch710n_b_wireless_noise_canceling_over_ear_headphones_1560807.jpg', 'Audifonos');

INSERT INTO productos (nombre, precio, stock, imagen_url, categoria) 
VALUES ('Sony WF-1000XM4 True Wireless Noise-Cancelling Earbuds', 2294.62, 0, 'https://routenote.com/blog/wp-content/uploads/2021/06/bf58d0245c06665a9d25624c802f8e2a-copy.jpg', 'Audifonos');

INSERT INTO productos (nombre, precio, stock, imagen_url, categoria) 
VALUES ('Sony WF-1000XM3 True Wireless Noise-Cancelling Earbuds', 2753.55, 0, 'https://th.bing.com/th/id/R.815a62502feeec94915c73975271d453?rik=ysM3AHThQ53LwQ&pid=ImgRaw&r=0', 'Audifonos');

INSERT INTO productos (nombre, precio, stock, imagen_url, categoria) 
VALUES ('Bose Noise Cancelling Headphones 700', 2753.55, 0, 'https://th.bing.com/th/id/R.38dc02402fb6d286e53cb126a45e2968?rik=HlDom5cUMO%2fizg&pid=ImgRaw&r=0', 'Audifonos');

INSERT INTO productos (nombre, precio, stock, imagen_url, categoria) 
VALUES ('Bose QuietComfort 35 II Wireless Bluetooth Headphones', 3214.95, 0, 'https://c1.zzounds.com/media/productmedia/fit,2018by3200/quality,85/Quiet_Comfort_35_HR11_Black-954299949004a438e25be01dde114025.jpg', 'Audifonos');

INSERT INTO productos (nombre, precio, stock, imagen_url, categoria) 
VALUES ('Bose SoundLink Around Ear Wireless Headphones II', 3687.45, 0, 'https://th.bing.com/th/id/OIP.rNmJDDh4Yx0vWb575IoU9gHaHa?w=221&h=220&c=7&r=0&o=5&pid=1.7', 'Audifonos');

INSERT INTO productos (nombre, precio, stock, imagen_url, categoria) 
VALUES ('Bose Sport Earbuds', 4148.85, 0, 'https://th.bing.com/th/id/OIP.fhadA8Sj17G7Q4mn_WeabgHaF4?rs=1&pid=ImgDetMain', 'Audifonos');

INSERT INTO productos (nombre, precio, stock, imagen_url, categoria) 
VALUES ('Bose SoundSport Wireless Headphones', 4610.25, 0, 'https://th.bing.com/th/id/OIP.9TwZWa15PrYsEF36gBMTGAHaHa?w=208&h=208&c=7&r=0&o=5&pid=1.7', 'Audifonos')




INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Logitech G213 Prodigy', 2748.10, 2, 'Mouse', 'https://th.bing.com/th/id/OIP.IBjJfFvuVuaiaKqWSWEOEwHaHa?rs=1&pid=ImgDetMain');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Logitech G Pro Mechanical Teclado', 3847.20, 1, 'Teclados', 'https://th.bing.com/th/id/R.936da2aa24d1a816eb3cca7a8ea430e6?rik=X6fvE5Y63OEquQ&pid=ImgRaw&r=0');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Logitech G915 Lightspeed Wireless RGB Mechanical Teclado', 4953.10, 2, 'Teclados', 'https://th.bing.com/th/id/R.f83f774bd2bd0372e24b8fcc77c60261?rik=%2bLmcZrY5HR1i%2bw&pid=ImgRaw&r=0');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Logitech G815 Lightsync RGB Mechanical Gaming Keyboard', 6058.64, 2, 'Teclados', 'https://www.bhphotovideo.com/images/images2500x2500/logitech_920_009000_g815_lightsync_rgb_mechanical_1502153.jpg');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Logitech G613 Lightspeed Wireless Mechanical Gaming Keyboard', 7163.18, 1, 'Teclados', 'https://th.bing.com/th/id/R.08f820d6b1cebe9b4d79553eb20c88b6?rik=C6YaSDVChAFGRA&pid=ImgRaw&r=0');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Razer BlackWidow Elite Mechanical Gaming Keyboard', 1308.69, 2, 'Teclados', 'https://th.bing.com/th/id/R.09e88dcb51c0f2c1ca3c483586520a8b?rik=7ZEBa%2f%2fq4j3iYA&pid=ImgRaw&r=0');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Razer Huntsman Elite Gaming Keyboard', 1804.65, 1, 'Teclados', 'https://th.bing.com/th/id/OIP.aikHH6bqwCn3zS84B-NJaAHaHa?w=500&h=500&rs=1&pid=ImgDetMain');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Razer Ornata V2 Gaming Keyboard', 2143.53, 2, 'Teclados', 'https://th.bing.com/th/id/OIP.QPgmTVG28RM7moQQDaRPpwHaHa?rs=1&pid=ImgDetMain');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Razer Cynosa V2 Gaming Keyboard', 2482.41, 0, 'Teclados', 'https://th.bing.com/th/id/OIP.JQ-mwMRVALY7bUDECYjn8QHaHa?rs=1&pid=ImgDetMain');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Razer BlackWidow V3 Mini HyperSpeed Wireless Mechanical Gaming Keyboard', 2763.78, 1, 'Teclados', 'https://th.bing.com/th/id/OIP.P-YzF1uarzv9rkYF6sl6JQHaEp?rs=1&pid=ImgDetMain');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Corsair K95 RGB Platinum XT Mechanical Gaming Keyboard', 1308.69, 1, 'Teclados', 'https://th.bing.com/th/id/OIP.QcVIaxwuzvAP2qomA2b9WgHaD-?rs=1&pid=ImgDetMain');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Corsair K70 RGB MK.2 Mechanical Gaming Keyboard', 1804.65, 0, 'Teclados', 'https://techgage.com/wp-content/uploads/2018/10/Corsair-K70-RGB-MK2-Low-Profile-Mechanical-Keyboard-RGB-Keys-1.jpg');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Corsair K68 RGB Mechanical Gaming Keyboard', 2143.53, 2, 'Teclados', 'https://th.bing.com/th/id/R.202339b57b42e9bd8c5534b1d7aaeb4c?rik=qpT9QJ0Vh4rhpg&pid=ImgRaw&r=0');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Corsair K65 LUX RGB Compact Mechanical Keyboard', 2482.41, 1, 'Teclados', 'https://www.cclonline.com/images/avante/CH-9110010-UK.png');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Corsair K55 RGB Pro XT Mechanical Gaming Keyboard', 2763.78, 1, 'Teclados', 'https://th.bing.com/th/id/R.6f0ffda04115572dd6162596ab86c2c8?rik=5Mj67NEQdkiQKQ&pid=ImgRaw&r=0');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Logitech G502 HERO', 763.82, 0, 'Mouse', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRya--MwFJNMYvb8kmQwXLIKOxA6aMusHBX0P6GNDYsWQ&s');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Logitech G703 LIGHTSPEED', 1089.83, 2, 'Mouse', 'https://baynao.com.do/baynao_images/1/product-9251-01.jpg');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Logitech G Pro X Superlight', 1634.75, 1, 'Mouse', 'https://m.media-amazon.com/images/I/51uy8gOG-iL._AC_SL1400_.jpg');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Logitech MX Master 3', 1089.83, 2, 'Mouse', 'https://m.media-amazon.com/images/I/613a-3jtieL._AC_UF894,1000_QL80_.jpg');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Logitech G203 LIGHTSYNC', 439.93, 0, 'Mouse', ': https://fercomse.com.do/wp-content/uploads/2023/07/7765-thickbox_default.jpg');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Razer DeathAdder V2', 763.82, 1, 'Mouse', 'https://oechsle.vteximg.com.br/arquivos/ids/15486748-1000-1000/image-0.jpg?v=638279799155400000');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Razer Viper Ultimate', 1634.75, 0, 'Mouse', 'https://m.media-amazon.com/images/I/61M7B24YNEL._AC_SL1500_.jpg');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Razer Basilisk Ultimate', 1838.56, 2, 'Mouse', 'https://m.media-amazon.com/images/I/71eXWvF3bEL.jpg');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Razer Naga Pro', 1634.75, 1, 'Mouse', 'https://microless.com/cdn/products/9ff36bb2bd9894e67be12451dca9f266-hi.jpg');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Razer Orochi V2', 763.82, 0, 'Mouse', 'https://th.bing.com/th/id/OIP.YbeM8wthKW9whyjDXbRSaAAAAA?rs=1&pid=ImgDetMain');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Corsair Dark Core RGB Pro SE', 989.13, 1, 'Mouse', 'https://b.scdn.gr/images/sku_main_images/022795/22795728/20200414153005_corsair_dark_core_rgb_pro_se.jpeg');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Corsair Ironclaw RGB Wireless', 879.32, 2, 'Mouse', 'https://th.bing.com/th/id/OIP.W94fJwj8DDR04oslTiW30gHaFg?rs=1&pid=ImgDetMain');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Corsair Nightsword RGB', 1879.32, 2, 'Mouse', 'https://4frag.ru/image/cache/data/product/corsair-nightsword-rgb-1-1000x1000.jpg');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Corsair M65 RGB Elite', 659.49, 1, 'Mouse', 'https://www.pcgamesn.com/wp-content/uploads/2019/01/Corsair-M65-RGB-ELITE.jpg');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Corsair Harpoon RGB Wireless', 549.59, 0, 'Mouse', 'https://th.bing.com/th/id/OIP.8L-VaYlrcvK4dQZZng0flQHaE8?rs=1&pid=ImgDetMain');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('SteelSeries Sensei Ten', 763.82, 0, 'Mouse', 'https://th.bing.com/th/id/OIP.BRWDR52wuNaJKK4Q1Swj8AHaHa?w=171&h=180&c=7&r=0&o=5&pid=1.7');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('SteelSeries Rival 3', 439.93, 1, 'Mouse', 'https://th.bing.com/th/id/OIP.GT_6PCO1o9b7mni_YBFscAHaEI?rs=1&pid=ImgDetMain');


INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('ASUS VG248QE', 7688.79, 2, 'Monitores', 'https://www.bing.com/images/blob?bcid=sizo2QAzEtcGVg');



INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('ASUS ROG Swift PG279Q', 16511.73, 1, 'Monitores', 'https://www.cclonline.com/images/avante/PG279Q.jpg');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('ASUS ROG Swift PG258Q', 18564.59, 0, 'Monitores', 'https://th.bing.com/th/id/R.d7e8027ce12ec8af3d604081e44d2a37?rik=R8mocqM%2bLMSkkg&pid=ImgRaw&r=0');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('ASUS VP28UQG', 9092.16, 2, 'Monitores', 'https://th.bing.com/th/id/OIP.3Yv86_kqdRJhPinVFrgTUAHaHa?rs=1&pid=ImgDetMain');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('ASUS TUF Gaming VG27AQ', 11365.20, 1, 'Monitores', 'https://c1.neweggimages.com/ProductImageCompressAll1280/24-281-087-V03.jpg');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Acer Predator XB271HU', 16511.73, 1, 'Monitores', 'https://s13emagst.akamaized.net/products/2448/2447556/images/res_5b8107b683c5ac351abbeb5d8dc125bf.jpg');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Acer R240HY', 4556.51, 1, 'Monitores', 'https://th.bing.com/th/id/OIP.YV5lgIa0PuYnQJStzJMYhQHaHa?rs=1&pid=ImgDetMain');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Acer SB220Q', 3771.64, 2, 'Monitores', 'https://th.bing.com/th/id/OIP.bkaG2pdftRuSxYaPVh-dFQHaHa?w=1000&h=1000&rs=1&pid=ImgDetMain');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Acer Predator X27', 55706.96, 1, 'Monitores', 'https://th.bing.com/th/id/R.832df88ef99434a768eb5d4536948018?rik=nDS4f6wRALr0Tg&pid=ImgRaw&r=0');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('Acer Nitro XV273K', 27112.39, 2, 'Monitores', 'https://th.bing.com/th/id/R.b38aba6d6e7e0e47433aede0661e367e?rik=CqiPilXHg%2bAQyA&pid=ImgRaw&r=0');

INSERT INTO productos (nombre, precio, stock, categoria, imagen_url) 
VALUES ('LG 34GN850-B', 37445.12, 2, 'Monitores', 'https://c1.neweggimages.com/ProductImageCompressAll1280/0JC-000P-00A64-V02.jpg');





