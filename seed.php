<?php
// Optional helper to seed lotteries; safe to run multiple times (upsert)
require_once __DIR__ . '/includes/init.php';

$sql = "INSERT INTO lotteries (code,name,description,price,numbers_required,number_min,number_max) VALUES
('X5','X-Series 5 Pick','Pick 5 numbers between 1 and 50.',2.00,5,1,50),
('Y6','Y-Series 6 Pick','Pick 6 numbers between 1 and 60.',2.50,6,1,60),
('Z3','Z-Series 3 Pick','Pick 3 numbers between 0 and 9.',1.00,3,0,9)
ON DUPLICATE KEY UPDATE
  name=VALUES(name),
  description=VALUES(description),
  price=VALUES(price),
  numbers_required=VALUES(numbers_required),
  number_min=VALUES(number_min),
  number_max=VALUES(number_max)";

if (!$mysqli->query($sql)) {
    http_response_code(500);
    die('Seeding failed: ' . $mysqli->error);
}

set_flash('success', 'Seeding complete.');
redirect('index.php');
