INSERT INTO Ad (
  seller_email, original_price, new_price, description, is_used, mileage,
  make, model, color, body_type, transmission, engine_type, engine_power, drive_type,
  door_number, seat_number, direct_CO2_emission, curb_weight, fuel_type, fuel_consumption,
  battery_type, battery_capacity, electric_range, ac_chargin_time
) VALUES
('koenimail', 18990, 16990, 'Peugeot 208 1.2 PureTech, très propre, entretien à jour, idéale ville.', 1, 62000,
 'Peugeot', '208', 'blanc', 'hayon', 'manuelle', 'thermique', 74, 'traction',
 5, 5, 110.0, 1090.0, 'essence', 5.2,
 NULL, NULL, NULL, NULL),

('koenimail', 25990, 23990, 'Renault Clio récente, faible kilométrage, parfaite pour trajets quotidiens.', 1, 18000,
 'Renault', 'Clio', 'gris', 'hayon', 'manuelle', 'thermique', 67, 'traction',
 5, 5, 118.0, 1130.0, 'essence', 5.0,
 NULL, NULL, NULL, NULL),

('koenimail', 34990, 32990, 'Volkswagen Golf TDI, sobre sur autoroute, carnet complet, très bon état.', 1, 78000,
 'Volkswagen', 'Golf', 'bleu', 'hayon', 'automatique', 'thermique', 85, 'traction',
 5, 5, 120.0, 1320.0, 'diesel', 4.6,
 NULL, NULL, NULL, NULL),

('koenimail', 40990, 38990, 'BMW Série 3, finition soignée, conduite dynamique, historique limpide.', 1, 54000,
 'BMW', 'Série 3', 'noir', 'sedan', 'automatique', 'thermique', 135, 'propulsion',
 4, 5, 145.0, 1490.0, 'essence', 6.6,
 NULL, NULL, NULL, NULL),

('koenimail', 29990, NULL, 'Toyota Corolla neuve, économique, garantie constructeur, prête à partir.', 0, 0,
 'Toyota', 'Corolla', 'rouge', 'sedan', 'automatique', 'hybride', 90, 'traction',
 4, 5, 95.0, 1370.0, 'hybride', 4.2,
 NULL, NULL, NULL, NULL),

('koenimail', 52990, 49990, 'Peugeot 3008 hybride rechargeable, confort et silence, recharge à domicile.', 1, 26000,
 'Peugeot', '3008', 'blanc', 'suv', 'automatique', 'hybride', 165, 'traction',
 5, 5, 35.0, 1760.0, 'hybride rechargeable', 1.7,
 'Lithium-ion', 13.2, 55, 240),

('koenimail', 21990, 19990, 'Renault Zoé, batterie 52 kWh, autonomie réelle correcte, idéale urbain/péri-urbain.', 1, 41000,
 'Renault', 'Zoe', 'bleu', 'hayon', 'automatique', 'électrique', 100, 'traction',
 5, 5, 0.0, 1502.0, 'électrique', 0.0,
 'Lithium-ion', 52.0, 380, 420),

('koenimail', 32990, 30990, 'Tesla Model 3, très bon état, conduite assistée, charge AC à la maison.', 1, 52000,
 'Tesla', 'Model 3', 'blanc', 'sedan', 'automatique', 'électrique', 208, 'propulsion',
 4, 5, 0.0, 1760.0, 'électrique', 0.0,
 'Lithium-ion', 60.0, 430, 480),

('koenimail', 28990, 26990, 'Peugeot e-208, sensation électrique, entretien léger, parfait pour la ville.', 1, 24000,
 'Peugeot', 'e-208', 'jaune', 'hayon', 'automatique', 'électrique', 100, 'traction',
 5, 5, 0.0, 1455.0, 'électrique', 0.0,
 'Lithium-ion', 50.0, 340, 420),

('koenimail', 46990, 43990, 'Hyundai Kona Electric, SUV compact, autonomie confortable, équipement complet.', 1, 36000,
 'Hyundai', 'Kona Electric', 'vert', 'suv', 'automatique', 'électrique', 150, 'traction',
 5, 5, 0.0, 1685.0, 'électrique', 0.0,
 'Lithium-ion', 64.0, 450, 540),

('koenimail', 58990, 55990, 'Kia EV6, grand confort, très bon état, idéal longs trajets en électrique.', 1, 29000,
 'Kia', 'EV6', 'gris', 'suv', 'automatique', 'électrique', 168, 'propulsion',
 5, 5, 0.0, 1970.0, 'électrique', 0.0,
 'Lithium-ion', 77.4, 510, 540),

('koenimail', 31990, 29990, 'Audi A3, finition premium, faible conso, agréable en ville et autoroute.', 1, 67000,
 'Audi', 'A3', 'noir', 'sedan', 'automatique', 'thermique', 110, 'traction',
 4, 5, 125.0, 1360.0, 'essence', 5.8,
 NULL, NULL, NULL, NULL),

('koenimail', 27990, 25990, 'Ford Focus, comportement routier excellent, entretien complet, pneus récents.', 1, 72000,
 'Ford', 'Focus', 'gris', 'hayon', 'manuelle', 'thermique', 92, 'traction',
 5, 5, 115.0, 1285.0, 'essence', 5.5,
 NULL, NULL, NULL, NULL),

('koenimail', 44990, 41990, 'Mercedes Classe C Coupé, ligne sportive, intérieur soigné, plaisir de conduite.', 1, 61000,
 'Mercedes', 'Classe C Coupé', 'noir', 'coupe', 'automatique', 'thermique', 150, 'propulsion',
 2, 4, 155.0, 1605.0, 'essence', 7.0,
 NULL, NULL, NULL, NULL),

('koenimail', 37990, 35990, 'Mazda MX-5 cabriolet, fun, légère, idéale week-end, historique clair.', 1, 48000,
 'Mazda', 'MX-5', 'rouge', 'convertible', 'manuelle', 'thermique', 97, 'propulsion',
 2, 2, 142.0, 1050.0, 'essence', 6.4,
 NULL, NULL, NULL, NULL),

('koenimail', 55990, 52990, 'Toyota Hilux, robuste, parfait chantier/loisir, 4x4, benne propre.', 1, 85000,
 'Toyota', 'Hilux', 'blanc', 'camion', 'manuelle', 'thermique', 110, '4x4',
 4, 5, 185.0, 2050.0, 'diesel', 7.9,
 NULL, NULL, NULL, NULL),

('koenimail', 64990, 61990, 'Volvo XC60, SUV familial, sécurité au top, confort premium, entretien suivi.', 1, 52000,
 'Volvo', 'XC60', 'bleu', 'suv', 'automatique', 'hybride', 183, '4x4',
 5, 5, 49.0, 2100.0, 'hybride rechargeable', 2.1,
 'Lithium-ion', 18.8, 70, 300);



INSERT INTO Picture (ad_id,path) VALUES
(3, '/asset/image/Voitures/car3.png'),
(4, '/asset/image/Voitures/car4.png'),
(5, '/asset/image/Voitures/car5.png'),
(6, '/asset/image/Voitures/car6.png'),
(7, '/asset/image/Voitures/car7.png'),
(8, '/asset/image/Voitures/car8.png'),
(9, '/asset/image/Voitures/car9.png'),
(10, '/asset/image/Voitures/car10.png'),
(11, '/asset/image/Voitures/car11.png'),
(12, '/asset/image/Voitures/car12.png'),
(13, '/asset/image/Voitures/car13.png'),
(14, '/asset/image/Voitures/car14.png'),
(15, '/asset/image/Voitures/car15.png'),
(16, '/asset/image/Voitures/car16.png'),
(17, '/asset/image/Voitures/car17.png'),
(18, '/asset/image/Voitures/car1.png'),
(19, '/asset/image/Voitures/car2.png');