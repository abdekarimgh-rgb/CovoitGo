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

  SELECT drivers.name AS driver_name, users.name AS passager, trips.departure_city, trips.arrival_city, trips.price, reservations.reservation_date , reservations.id AS reservation_id, reservations.trip_id, reservations.status, reservations.seats_reserved 
  from reservations 
  INNER JOIN trips
  ON reservations.trip_id = trips.id
  INNER JOIN users AS drivers
  ON trips.driver_id = drivers.id
  INNER JOIN users
  ON reservations.user_id = users.id
  WHERE users.id = 2;
  

  SELECT * FROM reservations;