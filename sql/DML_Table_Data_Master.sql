-- 1. ROLE

INSERT INTO role (nama_role) VALUES
    ('CEO'),
    ('Admin'),
    ('Kasir');

-- 2. USER
-- Password di-hash dengan bcrypt (pgcrypto)

INSERT INTO "user" (username, password, idrole) VALUES
    ('user01', crypt('super123', gen_salt('bf')), (SELECT idrole FROM role WHERE nama_role = 'CEO')),
    ('Admin',    crypt('admin123', gen_salt('bf')), (SELECT idrole FROM role WHERE nama_role = 'Admin')),
    ('user02',    crypt('kasir123', gen_salt('bf')), (SELECT idrole FROM role WHERE nama_role = 'Kasir')),
    ('user03',    crypt('kasir456', gen_salt('bf')), (SELECT idrole FROM role WHERE nama_role = 'Kasir'));

-- 3. SATUAN
-- status: TRUE = aktif, FALSE = nonaktif

INSERT INTO satuan (nama_satuan, status) VALUES
    ('Pcs',   TRUE),
    ('Box',   TRUE),
    ('Kg',    TRUE),
    ('Liter', TRUE),
    ('Lusin', TRUE);

-- 4. VENDOR
-- badan_hukum: TRUE = berbadan hukum, FALSE = tidak
-- status     : ENUM vendor_status ('Aktif', 'NonAktif', 'Blacklist')

INSERT INTO vendor (nama_vendor, badan_hukum, status) VALUES
    ('PT Sumber Makmur',  TRUE,  'Aktif'),
    ('CV Maju Jaya',      TRUE,  'Aktif'),
    ('UD Berkah Tani',    FALSE, 'Aktif'),
    ('PT Nusantara Abadi',TRUE,  'Aktif');

-- 5. BARANG 
-- jenis : ENUM barang_jenis ('Makanan', 'NonMakanan')
-- status: TRUE = aktif, FALSE = nonaktif

INSERT INTO barang (jenis, nama, idsatuan, status, harga) VALUES
    ('Makanan', 'Beras Premium 5kg', (SELECT idsatuan FROM satuan WHERE nama_satuan = 'Pcs'),   TRUE, 65000),
    ('Makanan', 'Minyak Goreng',     (SELECT idsatuan FROM satuan WHERE nama_satuan = 'Liter'), TRUE, 18000),
    ('Makanan', 'Gula Pasir',        (SELECT idsatuan FROM satuan WHERE nama_satuan = 'Kg'),    TRUE, 16000),
    ('NonMakanan', 'Sabun Mandi',       (SELECT idsatuan FROM satuan WHERE nama_satuan = 'Pcs'),   TRUE, 4500),
    ('NonMakanan', 'Tisu Wajah',        (SELECT idsatuan FROM satuan WHERE nama_satuan = 'Pcs'),   TRUE, 12000);

-- 6. MARGIN_PENJUALAN
-- persen : margin dalam persen (10 = 10%)
-- status : TRUE = aktif, FALSE = nonaktif

INSERT INTO margin_penjualan (persen, status, iduser) VALUES
    (10, FALSE, (SELECT iduser FROM "user" WHERE username = 'Admin')),
    (15, TRUE, (SELECT iduser FROM "user" WHERE username = 'Admin'));

