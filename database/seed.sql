-- database/seed.sql -- sample data
-- Demo passwords (stored below only as bcrypt hashes):
--   admin@nailsalon.rw  /  Admin@123
--   claire@example.com  /  Client@123   (jeanne@example.com uses the same password)
USE nail_salon;

INSERT INTO users (username, email, phone, password_hash, role) VALUES
('admin',  'admin@nailsalon.rw', '0788000000', '$2y$10$gjOBXI8UJA32tokHXB58JuQmXfdb1NvlUMPoi8EIgR.zO7v7pI5JC', 'admin'),
('claire', 'claire@example.com', '0788123456', '$2y$10$X1ERr/fJqJyQHUa.3//Xb.3h9ccUPRXh32knayPODL3DhUWJmk91q', 'client'),
('jeanne', 'jeanne@example.com', '0733445566', '$2y$10$X1ERr/fJqJyQHUa.3//Xb.3h9ccUPRXh32knayPODL3DhUWJmk91q', 'client');

INSERT INTO technicians (full_name, phone, specialization) VALUES
('Aline Uwase',      '0788111001', 'Manicure and pedicure'),
('Diane Mukamana',   '0788111002', 'Gel and acrylic nails'),
('Claudine Ishimwe', '0788111003', 'Nail art'),
('Grace Niyonsenga', '0788111004', 'Nail extensions');

INSERT INTO services (name, price, duration_minutes) VALUES
('Classic Manicure',  5000.00,  45),
('Classic Pedicure',  7000.00,  60),
('Gel Nails',        12000.00,  75),
('Acrylic Nails',    15000.00,  90),
('Nail Art',          8000.00,  45),
('Nail Extensions',  20000.00, 120);

INSERT INTO appointments (user_id, client_name, client_phone, tech_id, service_id, appointment_time, status) VALUES
(2, 'Claire Uwimana',          '0788123456', 1, 1, TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:00:00'), 'confirmed'),
(2, 'Claire Uwimana',          '0788123456', 2, 2, TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 1 DAY), '14:00:00'), 'pending'),
(2, 'Sandrine Mukamazimpaka',  '0722456789', 1, 3, TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 2 DAY), '09:00:00'), 'pending'),
(2, 'Claire Uwimana',          '0788123456', 3, 5, TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 3 DAY), '11:00:00'), 'completed'),
(2, 'Josiane Uwera',           '0733987654', 4, 4, TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 7 DAY), '15:00:00'), 'completed'),
(2, 'Claire Uwimana',          '0788123456', 2, 1, TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 2 DAY), '10:00:00'), 'cancelled');
