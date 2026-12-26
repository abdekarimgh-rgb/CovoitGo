
create database covoitgo;

use covoitgo;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(60) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);


CREATE TABLE trips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    driver_id INT NOT NULL,
    departure_city VARCHAR(100) NOT NULL,
    arrival_city VARCHAR(100) NOT NULL,
    trip_date DATE NOT NULL,
    trip_time TIME NOT NULL,
    price DECIMAL(8,2) NOT NULL,
    available_seats INT NOT NULL,
    status ENUM('available', 'full', 'cancelled') DEFAULT 'available',

    FOREIGN KEY (driver_id) REFERENCES users(id)
);


CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    trip_id INT NOT NULL,
    seats_reserved INT NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    reservation_date DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (trip_id) REFERENCES trips(id)
);


INSERT INTO users (name, email, password)
VALUES 
('Ahmed', 'ahmed@gmail.com', 'hash123'),
('Sara', 'sara@gmail.com', 'hash456'),
('Youssef', 'youssef@gmail.com', 'hash789');


DESCRIBE trips;

INSERT INTO trips (
    driver_id,
    departure_city, 
    arrival_city, 
    trip_date, 
    trip_time, 
    price, 
    available_seats, 
    status)
VALUES (1, 'Rabat', 'Casablanca', '2026-12-23', '08:00:00', 50.00, 3, 'available'),
(2, 'Safi', 'Marrakech', '2026-12-24', '09:30:00', 70.00, 2, 'available'),
(3, 'Rabat', 'Fes', '2026-12-25', '07:00:00', 90.00, 4, 'available'),
(1, 'Casablanca', 'Rabat', '2026-12-26', '18:00:00', 50.00, 3, 'full');


ALTER TABLE trips
ADD CONSTRAINT chk_price CHECK (price > 0);

ALTER TABLE trips
ADD CONSTRAINT chk_available_seats CHECK (available_seats > 0);


INSERT INTO reservations (
    user_id,
    trip_id,
    seats_reserved,
    status
)
VALUES
(2, 2, 1, 'confirmed'),
(3, 2, 2, 'pending'),
(1, 2, 1, 'confirmed'),
(3, 3, 1, 'pending');


SELECT users.name, trips.departure_city, trips.arrival_city, trips.trip_date, trips.trip_time, trips.price, trips.status
FROM trips INNER JOIN users on driver_id = users.id;


--RECHRCHER:

SELECT users.name, trips.departure_city, trips.arrival_city, trips.trip_date, trips.trip_time, trips.price, trips.status
FROM trips 
INNER JOIN users 
on driver_id = users.id
WHERE trips.departure_city = "rabat" and trips.arrival_city = "casablanca";


select users.name, trips.* from trips inner join users on trips.driver_id = users.id where driver_id = 10;

