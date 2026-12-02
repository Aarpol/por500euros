-- por500euros.com — datos iniciales
-- Importar después de schema_mysql.sql o schema_sqlite.sql

INSERT INTO categories (id, name, slug, description, position) VALUES
(1, 'Audio', 'audio', 'Objetos para escuchar mejor.', 1),
(2, 'Hogar', 'hogar', 'Piezas que hacen mejor el día a día.', 2),
(3, 'Accesorios', 'accesorios', 'Compañeros de vida, no de temporada.', 3);

INSERT INTO products (id, category_id, name, slug, tagline, description, details, price_cents, compare_at_cents, stock, sku, image, gallery, featured, active, created_at, updated_at) VALUES
(1, 1, 'Auriculares Monolith', 'auriculares-monolith',
 'Sonido de estudio, silencio de biblioteca.',
 'Auriculares cerrados con diafragmas de 45 mm, cable trenzado y almohadillas de piel. Un objeto sobrio, construido para durar y para escuchar de verdad. Nada de luces, nada de apps: solo sonido.',
 '["Diafragmas de 45 mm · 32 Ω","Almohadillas de piel reemplazables","Cable trenzado de 3 m + adaptador de 6,3 mm","Estuche rígido incluido","Garantía de 2 años"]',
 50000, NULL, 4, 'P5-AUD-01', '/assets/img/products/auriculares-monolith.jpg', '[]', 1, 1, '2026-11-02 10:00:00', NULL),
(2, 2, 'Cafetera Oro', 'cafetera-oro',
 'El ritual, sin ruido.',
 'Máquina espresso compacta de acero cepillado, 15 bares de presión y vaporizador regulable. Ocupa lo justo en la encimera y hace exactamente lo que debe: un café honesto, todas las mañanas.',
 '["15 bares de presión","Depósito de 1,2 litros","Portafiltros de 58 mm","Acero inoxidable cepillado","Garantía de 2 años"]',
 50000, NULL, 6, 'P5-HOG-01', '/assets/img/products/cafetera-oro.jpg', '[]', 1, 1, '2026-11-04 10:00:00', NULL),
(3, 2, 'Lámpara Halo', 'lampara-halo',
 'Luz cálida, forma rotunda.',
 'Una esfera de vidrio opalino sobre una base de travertino. Luz cálida de 2.700 K con tres intensidades y regulación táctil. Cuando se apaga, sigue siendo bonita.',
 '["Vidrio opalino soplado a mano","Base de travertino natural","LED integrado de 8 W · 2.700 K","Tres intensidades con control táctil","Garantía de 3 años"]',
 50000, NULL, 3, 'P5-HOG-02', '/assets/img/products/lampara-halo.jpg', '[]', 1, 1, '2026-11-06 10:00:00', NULL),
(4, 3, 'Bolsa Ruta', 'bolsa-ruta',
 'Piel que envejece bien.',
 'Bolsa de piel de curtición vegetal con compartimento acolchado para cámara o portátil de 13 pulgadas. Herrajes de latón macizo y correa ajustable. Está pensada para que el uso la mejore.',
 '["Piel de curtición vegetal","Compartimento acolchado para 13 pulgadas","Herrajes de latón macizo","Correa ajustable y desmontable","Garantía de 2 años"]',
 50000, NULL, 5, 'P5-ACC-01', '/assets/img/products/bolsa-ruta.jpg', '[]', 0, 1, '2026-11-08 10:00:00', NULL),
(5, 1, 'Altavoz Bloque', 'altavoz-bloque',
 'Pequeño, pesado, honesto.',
 'Altavoz portátil de aluminio y tejido técnico con sonido de 360°. Veinte horas de batería, resistencia al agua IPX5 y carga USB-C. Se lleva a todas partes y no pide atención.',
 '["Sonido omnidireccional de 360°","20 horas de autonomía","Resistencia al agua IPX5","Carga USB-C · Bluetooth 5.3","Garantía de 2 años"]',
 50000, NULL, 8, 'P5-AUD-02', '/assets/img/products/altavoz-bloque.jpg', '[]', 0, 1, '2026-11-10 10:00:00', NULL),
(6, 3, 'Reloj Meridiano', 'reloj-meridiano',
 'El tiempo, sin prisa.',
 'Reloj automático con movimiento Miyota 9039, caja de acero cepillado de 38 mm y esfera crema. Correa de piel intercambiable y fondo visto. Un reloj para mirar menos el reloj.',
 '["Movimiento automático Miyota 9039","Caja de acero de 38 mm","Cristal de zafiro abombado","Correa de piel intercambiable","Garantía de 2 años"]',
 50000, NULL, 2, 'P5-ACC-02', '/assets/img/products/reloj-meridiano.jpg', '[]', 0, 1, '2026-11-12 10:00:00', NULL);

-- Cuenta de administración inicial.
-- Email: admin@por500euros.com
-- Contraseña: Por500-Inicial-2026  (cámbiala al entrar, el panel te lo pedirá)
INSERT INTO admin_users (id, name, email, password_hash, must_change_password, last_login_at, created_at) VALUES
(1, 'Administración', 'admin@por500euros.com', '$2y$12$9s2e66zBqcnV/UluM7adW.EI/.UnOih6A31MUYVdenxH7aehl0bTG', 1, NULL, '2026-11-01 09:00:00');
