-- VIEW (PostgreSQL)
-- Bisa dijalankan ulang: memakai CREATE OR REPLACE VIEW.

-- View User tanpa Password
CREATE OR REPLACE VIEW v_user AS
SELECT
    u.iduser    AS uid,
    u.username  AS username,
    r.nama_role AS "role"
FROM "user" u
JOIN "role" r ON r.idrole = u.idrole;

-- View Barang dan Satuan
CREATE OR REPLACE VIEW v_barang AS
SELECT
    b.idbarang    AS "Id",
    b.nama        AS "Nama Barang",
    s.nama_satuan AS "Satuan",
    b.harga       AS "Harga",
    b.jenis       AS "Jenis",
    b.status      AS "Status"
FROM "barang" b
JOIN "satuan" s ON s.idsatuan = b.idsatuan;

-- View Margin Penjualan
CREATE OR REPLACE VIEW v_marginpenjualan AS
SELECT
    m.idmargin_penjualan AS "Id",
    m.persen             AS "Persen",
    m.status             AS "Status",
    u.username           AS "Dibuat Oleh",
    m.created_at         AS "Dibuat",
    m.updated_at         AS "Diubah"
FROM "margin_penjualan" m
JOIN "user" u ON u.iduser = m.iduser;

-- View pengadaan
CREATE OR REPLACE VIEW v_pengadaan AS
SELECT
    p.idpengadaan    AS "Id",
    p."timestamp"    AS "Waktu",
    v.nama_vendor    AS "Vendor",
    u.username       AS "Petugas",
    p.subtotal_nilai AS "Subtotal",
    p.ppn            AS "PPN",
    p.total_nilai    AS "Total",
    p.status         AS "Status"
FROM pengadaan p
JOIN vendor v ON v.idvendor = p.vendor_idvendor
JOIN "user" u ON u.iduser   = p.user_iduser;

-- view detail pengadaan
CREATE OR REPLACE VIEW v_detail_pengadaan AS
SELECT
    d.iddetail_pengadaan AS "Id",
    d.idpengadaan        AS "Id Pengadaan",
    b.nama               AS "Nama Barang",
    s.nama_satuan        AS "Satuan",
    d.harga_satuan       AS "Harga Satuan",
    d.jumlah             AS "Jumlah",
    d.sub_total          AS "Subtotal"
FROM detail_pengadaan d
JOIN barang b ON b.idbarang = d.idbarang
JOIN satuan s ON s.idsatuan = b.idsatuan;

-- view penerimaan
CREATE OR REPLACE VIEW v_penerimaan AS
SELECT
    pn.idpenerimaan AS "Id",
    pn.created_at   AS "Waktu",
    pn.idpengadaan  AS "Id Pengadaan",
    v.nama_vendor   AS "Vendor",
    u.username      AS "Petugas",
    pn.status       AS "Status"
FROM penerimaan pn
JOIN pengadaan p ON p.idpengadaan = pn.idpengadaan
JOIN vendor v    ON v.idvendor    = p.vendor_idvendor
JOIN "user" u    ON u.iduser      = pn.iduser;

-- view detail penerimaan
CREATE OR REPLACE VIEW v_detail_penerimaan AS
SELECT
    d.iddetail_penerimaan AS "Id",
    d.idpenerimaan        AS "Id Penerimaan",
    b.nama                AS "Nama Barang",
    s.nama_satuan         AS "Satuan",
    d.harga_satuan_terima AS "Harga Satuan",
    d.jumlah_terima       AS "Jumlah Diterima",
    d.sub_total_terima    AS "Subtotal"
FROM detail_penerimaan d
JOIN barang b ON b.idbarang = d.barang_idbarang
JOIN satuan s ON s.idsatuan = b.idsatuan;

-- view penjualan
CREATE OR REPLACE VIEW v_penjualan AS
SELECT
    pj.idpenjualan   AS "Id",
    pj.created_at    AS "Waktu",
    u.username       AS "Kasir",
    m.persen         AS "Margin",
    pj.subtotal_nilai AS "Subtotal",
    pj.ppn           AS "PPN",
    pj.total_nilai   AS "Total"
FROM penjualan pj
JOIN "user" u            ON u.iduser = pj.iduser
JOIN margin_penjualan m  ON m.idmargin_penjualan = pj.idmargin_penjualan;

-- view detail penjualan
CREATE OR REPLACE VIEW v_detail_penjualan AS
SELECT
    d.iddetail_penjualan    AS "Id",
    d.penjualan_idpenjualan AS "Id Penjualan",
    b.nama                  AS "Nama Barang",
    s.nama_satuan           AS "Satuan",
    d.harga_satuan          AS "Harga Satuan",
    d.jumlah                AS "Jumlah",
    d.subtotal              AS "Subtotal"
FROM detail_penjualan d
JOIN barang b ON b.idbarang = d.idbarang
JOIN satuan s ON s.idsatuan = b.idsatuan;

-- view retur
CREATE OR REPLACE VIEW v_retur AS
SELECT
    r.idretur      AS "Id",
    r.created_at   AS "Waktu",
    r.idpenerimaan AS "Id Penerimaan",
    v.nama_vendor  AS "Vendor",
    u.username     AS "Petugas"
FROM retur r
JOIN penerimaan pn ON pn.idpenerimaan = r.idpenerimaan
JOIN pengadaan p   ON p.idpengadaan   = pn.idpengadaan
JOIN vendor v      ON v.idvendor      = p.vendor_idvendor
JOIN "user" u      ON u.iduser        = r.iduser;

-- view detail retur
CREATE OR REPLACE VIEW v_detail_retur AS
SELECT
    dr.iddetail_retur AS "Id",
    dr.idretur        AS "Id Retur",
    b.nama            AS "Nama Barang",
    dr.jumlah         AS "Jumlah Retur",
    dr.alasan         AS "Alasan"
FROM detail_retur dr
JOIN detail_penerimaan dp ON dp.iddetail_penerimaan = dr.iddetail_penerimaan
JOIN barang b             ON b.idbarang = dp.barang_idbarang;

-- view Riwayat kartu stok
CREATE OR REPLACE VIEW v_kartu_stok AS
SELECT
    k.idkartu_stok    AS "Id",
    k.idbarang        AS "Id Barang",
    b.nama            AS "Nama Barang",
    k.created_at      AS "Waktu",
    k.jenis_transaksi AS "Jenis Transaksi",
    k.idtransaksi     AS "Id Transaksi",
    k.masuk           AS "Masuk",
    k.keluar          AS "Keluar",
    k.stock           AS "Stok"
FROM kartu_stok k
JOIN barang b ON b.idbarang = k.idbarang;

-- view Stok terkini per barang (ambil saldo terakhir dari kartu_stok)
CREATE OR REPLACE VIEW v_stok_barang AS
SELECT
    b.idbarang                AS "Id",
    b.nama                    AS "Nama Barang",
    s.nama_satuan             AS "Satuan",
    COALESCE(k.stock, 0)      AS "Stok"
FROM barang b
JOIN satuan s ON s.idsatuan = b.idsatuan
LEFT JOIN (
    SELECT DISTINCT ON (idbarang) idbarang, stock
    FROM   kartu_stok
    ORDER  BY idbarang, idkartu_stok DESC
) k ON k.idbarang = b.idbarang;

-- view barang yang aktif
CREATE OR REPLACE VIEW v_barang_aktif AS
SELECT
    b.idbarang    AS "Id",
    b.nama        AS "Nama Barang",
    s.nama_satuan AS "Satuan",
    b.harga       AS "Harga"
FROM barang b
JOIN satuan s ON s.idsatuan = b.idsatuan
WHERE b.status;

-- view vendor yang aktif
CREATE OR REPLACE VIEW v_vendor_aktif AS
SELECT
    idvendor    AS "Id",
    nama_vendor AS "Nama Vendor",
    badan_hukum AS "Badan Hukum"
FROM vendor
WHERE status = 'Aktif';