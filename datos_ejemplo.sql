USE america;

-- Insertar datos de ejemplo en la tabla articulos
INSERT INTO articulos (codigo, descripcion, precio1, precio2, stock, tipo_moneda, foto, nivel_aparicion, rubro, subrubro) VALUES
('PC001', 'PC Gamer Intel i7 16GB RAM', 150000.00, 180000.00, 5, 'ARS', 'pc_gamer.jpg', 1, 'Computadoras', 'Gaming'),
('MON001', 'Monitor LG 24" Full HD', 45000.00, 52000.00, 8, 'ARS', 'monitor_lg.jpg', 2, 'Periféricos', 'Monitores'),
('TEC001', 'Teclado Mecánico RGB', 25000.00, 30000.00, 15, 'ARS', 'teclado_mecanico.jpg', 3, 'Periféricos', 'Teclados'),
('MOUSE001', 'Mouse Gaming RGB 16000 DPI', 15000.00, 18000.00, 20, 'ARS', 'mouse_gaming.jpg', 2, 'Periféricos', 'Mouse'),
('NOTE001', 'Notebook HP 15" i5 8GB', 280000.00, 320000.00, 3, 'ARS', 'notebook_hp.jpg', 1, 'Notebooks', 'Empresarial'),
('SSD001', 'SSD Kingston 480GB', 35000.00, 42000.00, 12, 'ARS', 'ssd_kingston.jpg', 3, 'Almacenamiento', 'SSD'),
('RAM001', 'Memoria RAM 16GB DDR4', 28000.00, 35000.00, 10, 'ARS', 'ram_ddr4.jpg', 2, 'Componentes', 'Memoria'),
('AUD001', 'Auriculares Gaming 7.1', 22000.00, 28000.00, 7, 'ARS', 'auriculares_gaming.jpg', 3, 'Audio', 'Auriculares'),
('UPS001', 'UPS APC 1500VA', 85000.00, 95000.00, 4, 'ARS', 'ups_apc.jpg', 2, 'Energía', 'UPS'),
('RED001', 'Router WiFi 6 AX3000', 45000.00, 55000.00, 6, 'ARS', 'router_wifi6.jpg', 1, 'Redes', 'Routers'); 