<?php
require_once 'BookingDao.php';

$bookingDao = new BookingDao();

$bookingDao->insert([
    'user_id' => 3,
    'class_id' => 3,
    'booking_date' => '2023-10-01 13:20:00',
    'status' => 'cancelled'
]);

$bookings = $bookingDao->getAll();
print_r($bookings);

?>