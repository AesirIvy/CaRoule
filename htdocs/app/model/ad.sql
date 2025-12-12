INSERT INTO Ad (seller_email, content, is_used, mileage, make, model, color, body_type, transmission, engine_type, engine_power, drive_type, door_number, seat_number, direct_CO2_emission, curb_weight, fuel_type, fuel_consumption)
VALUES ('test@example.com', 'Voiture en très bon état', 1, 50000, 'Peugeot', '208', 'Rouge', 'Hatchback', 'Manuelle', 'Essence', 75, 'Traction', 5, 5, 120.5, 1100, 'Essence', 5.5);

INSERT INTO Picture (ad_id, picture_path)
VALUES
(1, '/asset/image/Voitures/voiture_1.jpg'),
(1, '/asset/image/Voitures/voiture_2.jpg'),
(1, '/asset/image/Voitures/voiture_3.jpg');