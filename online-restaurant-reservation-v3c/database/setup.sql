-- Run once against foodreserve_db after creating the existing application tables.
-- Existing account roles remain intact; the role column can now store manager.
ALTER TABLE users MODIFY role VARCHAR(20) NOT NULL DEFAULT 'customer';

-- Sample public listings are inserted only when that name is not already present.
INSERT INTO restaurants (name, location, phone)
SELECT 'Heaven Restaurant', 'Kigali, Kiyovu', '+250 788 000 001'
WHERE NOT EXISTS (SELECT 1 FROM restaurants WHERE name = 'Heaven Restaurant');
INSERT INTO restaurants (name, location, phone)
SELECT 'Poivre Noir', 'Kigali, Nyarutarama', '+250 788 000 002'
WHERE NOT EXISTS (SELECT 1 FROM restaurants WHERE name = 'Poivre Noir');
INSERT INTO restaurants (name, location, phone)
SELECT 'Khana Khazana', 'Kigali, Kiyovu', '+250 788 000 003'
WHERE NOT EXISTS (SELECT 1 FROM restaurants WHERE name = 'Khana Khazana');

-- Add two available tables to each sample restaurant only if it has no tables yet.
INSERT INTO `tables` (restaurant_id, table_number, capacity, status)
SELECT r.restaurant_id, '1', 2, 'available' FROM restaurants r
WHERE r.name = 'Heaven Restaurant'
  AND NOT EXISTS (SELECT 1 FROM `tables` t WHERE t.restaurant_id = r.restaurant_id);
INSERT INTO `tables` (restaurant_id, table_number, capacity, status)
SELECT r.restaurant_id, '2', 4, 'available' FROM restaurants r
WHERE r.name = 'Heaven Restaurant'
  AND NOT EXISTS (SELECT 1 FROM `tables` t WHERE t.restaurant_id = r.restaurant_id AND t.table_number = '2');
INSERT INTO `tables` (restaurant_id, table_number, capacity, status)
SELECT r.restaurant_id, '1', 2, 'available' FROM restaurants r
WHERE r.name = 'Poivre Noir'
  AND NOT EXISTS (SELECT 1 FROM `tables` t WHERE t.restaurant_id = r.restaurant_id);
INSERT INTO `tables` (restaurant_id, table_number, capacity, status)
SELECT r.restaurant_id, '2', 4, 'available' FROM restaurants r
WHERE r.name = 'Poivre Noir'
  AND NOT EXISTS (SELECT 1 FROM `tables` t WHERE t.restaurant_id = r.restaurant_id AND t.table_number = '2');
INSERT INTO `tables` (restaurant_id, table_number, capacity, status)
SELECT r.restaurant_id, '1', 2, 'available' FROM restaurants r
WHERE r.name = 'Khana Khazana'
  AND NOT EXISTS (SELECT 1 FROM `tables` t WHERE t.restaurant_id = r.restaurant_id);
INSERT INTO `tables` (restaurant_id, table_number, capacity, status)
SELECT r.restaurant_id, '2', 4, 'available' FROM restaurants r
WHERE r.name = 'Khana Khazana'
  AND NOT EXISTS (SELECT 1 FROM `tables` t WHERE t.restaurant_id = r.restaurant_id AND t.table_number = '2');
