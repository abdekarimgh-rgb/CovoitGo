SELECT users.name, trips.departure_city, trips.arrival_city, trips.trip_date, trips.trip_time, trips.price, trips.status
FROM trips INNER JOIN users on driver_id = users.id;

DESCRIBE trips;
--RECHRCHER:

SELECT users.name, trips.departure_city, trips.arrival_city, trips.trip_date, trips.trip_time, trips.price, trips.status
FROM trips 
INNER JOIN users 
on driver_id = users.id
WHERE trips.departure_city = "rabat" and trips.arrival_city = "casablanca";


select users.name, trips.* from trips inner join users on trips.driver_id = users.id where driver_id = 10;