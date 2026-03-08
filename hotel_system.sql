CREATE TABLE users (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL,
  email    VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  guest_name  VARCHAR(150) NOT NULL,
  room_number VARCHAR(20)  NOT NULL,
  room_type   VARCHAR(50)  NOT NULL,
  check_in    DATE         NOT NULL,
  check_out   DATE         NOT NULL,
  price       DECIMAL(10,2)NOT NULL,
  created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);