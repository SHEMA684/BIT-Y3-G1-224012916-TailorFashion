USE tailor_fashion;
-- Demo password for both users below is:  password   (change after first login!)
INSERT INTO users (username,email,password_hash,role) VALUES
('admin','admin@tailorfashion.rw','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin'),
('staff1','staff1@tailorfashion.rw','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','staff');

INSERT INTO tailors (full_name,phone,specialty) VALUES
('Claudine Uwase','0788111222','Wedding gowns'),
('Beatrice Mukamana','0788333444','Kitenge dresses'),
('Josiane Ingabire','0788555666','Suits & blazers'),
('Alice Nyirahabimana','0788777888','Alterations'),
('Divine Umutoni','0788999000','Traditional Umushanana');

INSERT INTO customers (full_name,phone,measurements) VALUES
('Aline Mutesi','0722100100','Bust 90, Waist 70, Hip 96, Length 110'),
('Grace Uwimana','0722100200','Bust 86, Waist 66, Hip 92, Length 105'),
('Sandrine Kamikazi','0722100300','Bust 94, Waist 76, Hip 100, Length 115'),
('Chantal Iradukunda','0722100400','Bust 88, Waist 68, Hip 94, Length 108'),
('Joyce Mukeshimana','0722100500','Bust 92, Waist 72, Hip 98, Length 112'),
('Esther Uwera','0722100600',NULL);

INSERT INTO orders (customer_id,tailor_id,garment_type,amount,due_date,status) VALUES
(1,1,'Wedding gown',250000.00,'2026-12-20','in_progress'),
(2,2,'Kitenge dress',45000.00,'2026-11-30','pending'),
(3,3,'Skirt suit',80000.00,'2026-12-05','pending'),
(4,4,'Dress alteration',10000.00,'2026-11-25','ready'),
(5,5,'Umushanana set',120000.00,'2026-12-15','in_progress'),
(1,2,'Bridesmaid dress',60000.00,'2026-12-18','pending'),
(6,3,'Blazer',55000.00,'2026-11-10','delivered'),
(2,4,'Hem & resize',8000.00,'2026-11-08','cancelled');
