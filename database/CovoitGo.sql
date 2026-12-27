-- ConvoiGo.sql

CREATE DATABASE users_data;

USE users_data;  

CREATE TABLE users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150),
    full_name  VARCHAR(100),
    phone  VARCHAR(20),
    password VARCHAR(255),
    created_at  DATETIME
);

CREATE TABLE trips(
   id INT PRIMARY KEY AUTO_INCREMENT,
   driver_id INT ,
   FOREIGN KEY (driver_id) REFERENCES users(id),
   depatrure_city  VARCHAR(100),
   arrial_cty VARCHAR(100),
   trip_date  DATE,
   departure_time  TIME,
   price DECIMAL(10,2),
   available_seats INT
);


CREATE TABLE reservations(
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT,
    FOREIGN KEY (trip_id) REFERENCES trips(id),
    passanger_id INT,
    FOREIGN KEY (passanger_id) REFERENCES users(id),
    seats_reserved INT,
    status ENUM('pending' , 'confirmed' , 'cancelled'),
    created_at DATETIME
);


CREATE TABLE review (
    id INT PRIMARY KEY AUTO_INCREMENT,
    reservation_id INT UNIQUE,
    FOREIGN KEY (reservation_id) REFERENCES reservations(id),
    rating TINYINT CHECK (rating BETWEEN 1 AND 5),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);



-- 1. USERS
INSERT INTO users (id, email, full_name, phone, password, created_at)
VALUES
(1, 'ahmed@gmail.com', 'Ahmed El Amrani', '0612345678', 'fake_hash_1', '2026-12-01 10:00:00'),
(2, 'youssef@gmail.com', 'Youssef Benali', '0623456789', 'fake_hash_2', '2026-12-02 11:30:00'),
(3, 'sara@gmail.com', 'Sara Alaoui', '0634567890', 'fake_hash_3', '2026-12-03 09:15:00'),
(4, 'omar@gmail.com', 'Omar Tazi', '0645678901', 'fake_hash_4', '2026-12-04 14:20:00'),
(5, 'salma@gmail.com', 'Salma Idrissi', '0656789012', 'fake_hash_5', '2026-12-05 16:00:00'),
(6, 'hamza@gmail.com', 'Hamza Berrada', '0667890123', 'fake_hash_6', '2026-12-06 12:00:00'),
(7, 'imane@gmail.com', 'Imane Fassi', '0678901234', 'fake_hash_7', '2026-12-07 08:45:00'),
(8, 'karim@gmail.com', 'Karim Chraibi', '0689012345', 'fake_hash_8', '2026-12-08 17:30:00');


-- 2. TRIPS
INSERT INTO trips (
    id, driver_id, depatrure_city, arrial_cty,
    trip_date, departure_time, price, available_seats
)
VALUES
(1, 1, 'Casablanca', 'Rabat', '2026-12-25', '08:00:00', 45.00, 3),
(2, 2, 'Rabat', 'Marrakech', '2026-12-26', '09:30:00', 120.00, 4),
(3, 3, 'Casablanca', 'El Jadida', '2026-12-27', '10:00:00', 35.00, 2),
(4, 4, 'Marrakech', 'Agadir', '2026-12-28', '07:30:00', 80.00, 3),
(5, 1, 'Rabat', 'Tangier', '2026-12-29', '06:00:00', 100.00, 4),
(6, 2, 'Casablanca', 'Fes', '2026-12-30', '11:00:00', 110.00, 3);


-- 3. RESERVATIONS
INSERT INTO reservations (
    id, trip_id, passanger_id, seats_reserved, status, created_at
)
VALUES
(1, 1, 5, 1, 'confirmed', '2026-12-10 10:00:00'),
(2, 1, 6, 1, 'confirmed', '2026-12-11 11:00:00'),
(3, 2, 7, 2, 'pending', '2026-12-12 12:00:00'),
(4, 2, 8, 1, 'confirmed', '2026-12-13 13:00:00'),
(5, 3, 5, 1, 'cancelled', '2026-12-14 14:00:00'),
(6, 4, 6, 2, 'confirmed', '2026-12-15 15:00:00'),
(7, 5, 7, 1, 'pending', '2026-12-16 16:00:00'),
(8, 6, 8, 2, 'confirmed', '2026-12-17 17:00:00');


-- 4. REVIEWS
INSERT INTO review (
    id, reservation_id, rating, created_at
)
VALUES
(1, 1, 5, '2026-12-25 12:00:00'),
(2, 2, 4, '2026-12-25 13:00:00'),
(3, 4, 5, '2026-12-26 18:00:00'),
(4, 6, 3, '2026-12-28 15:00:00'),
(5, 8, 4, '2026-12-30 19:00:00');


-- 5. test de jointure 'INNERJOIN'

-- select * from reservations as r inner join users u on r.id=u.id;
-- select id, email, full_name  from reservations as r inner join users u on r.id=u.id;
-- select r.id, email, full_name,status  from reservations as r inner join users u on r.id=u.id;


-- 6. test de jointure 'right join'


-- SELECT * FROM users RIGHT JOIN trips ON users.id = trips.id;

-- 7 test de jointure 'left join'

-- SELECT * FROM users LEFT JOIN trips ON users.id = trips.id;


-- 8 test COUNT

-- COUNT() Syntax
-- SELECT COUNT([DISTINCT] column_name | *) FROM table_name WHERE condition;

-- 9

-- SUM() Syntax
-- SELECT SUM(id) trips.id