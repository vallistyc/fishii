-- MEMASANG EXTENSION pgcrypto untuk Hashing Password
-- Hashing Password nantinya akan menggunakan Algoritma Blow Fish
-- Mulanya mau menggunakan SHA256crypt namun ternyata tidak kompatibel dengan Laravel
CREATE EXTENSION IF NOT EXISTS pgcrypto;

-- TIPE ENUM
CREATE TYPE vendor_status        AS ENUM ('Aktif', 'NonAktif', 'Blacklist');
CREATE TYPE barang_jenis         AS ENUM ('Makanan', 'NonMakanan');
CREATE TYPE jenis_transaksi_stok AS ENUM ('Penerimaan', 'Penjualan', 'Retur');


-- DATA MASTER
CREATE TABLE "role" (
    idrole      INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nama_role   VARCHAR(100) NOT NULL
);

CREATE TABLE "user" (
    iduser      INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    username    VARCHAR(45)  NOT NULL UNIQUE,
    password    VARCHAR(100) NOT NULL,
    idrole      INT NOT NULL,
    CONSTRAINT fk_user_role FOREIGN KEY (idrole) REFERENCES role (idrole)
);

CREATE TABLE "satuan" (
    idsatuan    INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nama_satuan VARCHAR(45) NOT NULL,
    status      BOOLEAN NOT NULL DEFAULT TRUE
);

-- Kolom badan hukum diartikan sebagai 'Ada Tidaknya Badan Hukum dari Vendor yang Bersangkutan'
-- Kolom status vendor diartikan sebagai 'Kondisi Vendor yang terdiri dari 3 status : Aktif (masih beroperasi), NonAktif (Vendornya sudah Tutup), dan Blacklist (Vendor yang tidak ingin diajak kerjasama lagi selama-lamanya)'
CREATE TABLE "vendor" (
    idvendor     INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nama_vendor  VARCHAR(100) NOT NULL,
    badan_hukum  BOOLEAN NOT NULL DEFAULT TRUE,
    status       vendor_status NOT NULL DEFAULT 'Aktif'
);

CREATE TABLE "barang" (
    idbarang    INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    jenis       barang_jenis NOT NULL,
    nama        VARCHAR(45) NOT NULL,
    idsatuan    INT NOT NULL,
    status      BOOLEAN NOT NULL DEFAULT TRUE,
    harga       INT NOT NULL DEFAULT 0 CHECK (harga >= 0),
    CONSTRAINT fk_barang_satuan FOREIGN KEY (idsatuan) REFERENCES satuan (idsatuan)
);

CREATE TABLE "margin_penjualan" (
    idmargin_penjualan INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    created_at         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    persen             DOUBLE PRECISION NOT NULL CHECK (persen >= 0),
    status             BOOLEAN NOT NULL DEFAULT TRUE,
    iduser             INT NOT NULL,
    updated_at         TIMESTAMP,
    CONSTRAINT fk_margin_user FOREIGN KEY (iduser) REFERENCES "user" (iduser)
);

-- PENJUALAN
CREATE TABLE "penjualan" (
    idpenjualan        INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    created_at         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    subtotal_nilai     INT NOT NULL DEFAULT 0 CHECK (subtotal_nilai >= 0),
    ppn                INT NOT NULL DEFAULT 0 CHECK (ppn >= 0),
    total_nilai        INT NOT NULL DEFAULT 0 CHECK (total_nilai >= 0),
    iduser             INT NOT NULL,
    idmargin_penjualan INT NOT NULL,
    CONSTRAINT fk_penjualan_user   FOREIGN KEY (iduser) REFERENCES "user" (iduser),
    CONSTRAINT fk_penjualan_margin FOREIGN KEY (idmargin_penjualan)
        REFERENCES margin_penjualan (idmargin_penjualan)
);

CREATE TABLE "detail_penjualan" (
    iddetail_penjualan    BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    harga_satuan          INT NOT NULL CHECK (harga_satuan >= 0),
    jumlah                INT NOT NULL CHECK (jumlah > 0),
    subtotal              INT NOT NULL CHECK (subtotal >= 0),
    penjualan_idpenjualan INT NOT NULL,
    idbarang              INT NOT NULL,
    CONSTRAINT fk_dpenjualan_penjualan FOREIGN KEY (penjualan_idpenjualan)
        REFERENCES penjualan (idpenjualan) ON DELETE CASCADE,
    CONSTRAINT fk_dpenjualan_barang FOREIGN KEY (idbarang) REFERENCES barang (idbarang)
);

-- PENGADAAN
CREATE TABLE "pengadaan" (
    idpengadaan      BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    "timestamp"      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    user_iduser      INT NOT NULL,
    status           BOOLEAN NOT NULL DEFAULT TRUE,
    vendor_idvendor  INT NOT NULL,
    subtotal_nilai   INT NOT NULL DEFAULT 0 CHECK (subtotal_nilai >= 0),
    ppn              INT NOT NULL DEFAULT 0 CHECK (ppn >= 0),
    total_nilai      INT NOT NULL DEFAULT 0 CHECK (total_nilai >= 0),
    CONSTRAINT fk_pengadaan_user   FOREIGN KEY (user_iduser) REFERENCES "user" (iduser),
    CONSTRAINT fk_pengadaan_vendor FOREIGN KEY (vendor_idvendor) REFERENCES vendor (idvendor)
);

CREATE TABLE "detail_pengadaan" (
    iddetail_pengadaan BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    harga_satuan       INT NOT NULL CHECK (harga_satuan >= 0),
    jumlah             INT NOT NULL CHECK (jumlah > 0),
    sub_total          INT NOT NULL CHECK (sub_total >= 0),
    idbarang           INT NOT NULL,
    idpengadaan        BIGINT NOT NULL,
    CONSTRAINT fk_dpengadaan_barang    FOREIGN KEY (idbarang) REFERENCES barang (idbarang),
    CONSTRAINT fk_dpengadaan_pengadaan FOREIGN KEY (idpengadaan)
        REFERENCES pengadaan (idpengadaan) ON DELETE CASCADE
);

-- PENERIMAAN
CREATE TABLE "penerimaan" (
    idpenerimaan BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status       BOOLEAN NOT NULL DEFAULT TRUE,
    idpengadaan  BIGINT NOT NULL,
    iduser       INT NOT NULL,
    CONSTRAINT fk_penerimaan_pengadaan FOREIGN KEY (idpengadaan) REFERENCES pengadaan (idpengadaan),
    CONSTRAINT fk_penerimaan_user      FOREIGN KEY (iduser) REFERENCES "user" (iduser)
);

CREATE TABLE "detail_penerimaan" (
    iddetail_penerimaan  BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    idpenerimaan         BIGINT NOT NULL,
    barang_idbarang      INT NOT NULL,
    jumlah_terima        INT NOT NULL CHECK (jumlah_terima > 0),
    harga_satuan_terima  INT NOT NULL CHECK (harga_satuan_terima >= 0),
    sub_total_terima     INT NOT NULL CHECK (sub_total_terima >= 0),
    CONSTRAINT fk_dpenerimaan_penerimaan FOREIGN KEY (idpenerimaan)
        REFERENCES penerimaan (idpenerimaan) ON DELETE CASCADE,
    CONSTRAINT fk_dpenerimaan_barang FOREIGN KEY (barang_idbarang) REFERENCES barang (idbarang)
);

-- RETUR
CREATE TABLE "retur" (
    idretur      BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    idpenerimaan BIGINT NOT NULL,
    iduser       INT NOT NULL,
    CONSTRAINT fk_retur_penerimaan FOREIGN KEY (idpenerimaan) REFERENCES penerimaan (idpenerimaan),
    CONSTRAINT fk_retur_user       FOREIGN KEY (iduser) REFERENCES "user" (iduser)
);

CREATE TABLE "detail_retur" (
    iddetail_retur      INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    jumlah              INT NOT NULL CHECK (jumlah > 0),
    alasan              VARCHAR(200),
    idretur             BIGINT NOT NULL,
    iddetail_penerimaan BIGINT NOT NULL,
    CONSTRAINT fk_dretur_retur FOREIGN KEY (idretur) REFERENCES retur (idretur) ON DELETE CASCADE,
    CONSTRAINT fk_dretur_dpenerimaan FOREIGN KEY (iddetail_penerimaan)
        REFERENCES detail_penerimaan (iddetail_penerimaan)
);

-- KARTU STOK
CREATE TABLE "kartu_stok" (
    idkartu_stok    BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    jenis_transaksi jenis_transaksi_stok NOT NULL,  -- sumber transaksi (idtransaksi merujuk ke tabel ini)
    masuk           INT NOT NULL DEFAULT 0 CHECK (masuk >= 0),
    keluar          INT NOT NULL DEFAULT 0 CHECK (keluar >= 0),
    stock           INT NOT NULL DEFAULT 0 CHECK (stock >= 0),
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    idtransaksi     INT NOT NULL,                   -- id penerimaan / penjualan / retur
    idbarang        INT NOT NULL,
    CONSTRAINT fk_kartustok_barang FOREIGN KEY (idbarang) REFERENCES barang (idbarang)
);

-- INDEX FK
CREATE INDEX idx_user_idrole               ON "user" (idrole);
CREATE INDEX idx_barang_idsatuan           ON barang (idsatuan);
CREATE INDEX idx_margin_iduser             ON margin_penjualan (iduser);
CREATE INDEX idx_penjualan_iduser          ON penjualan (iduser);
CREATE INDEX idx_penjualan_idmargin        ON penjualan (idmargin_penjualan);
CREATE INDEX idx_dpenjualan_penjualan      ON detail_penjualan (penjualan_idpenjualan);
CREATE INDEX idx_dpenjualan_barang         ON detail_penjualan (idbarang);
CREATE INDEX idx_pengadaan_user            ON pengadaan (user_iduser);
CREATE INDEX idx_pengadaan_vendor          ON pengadaan (vendor_idvendor);
CREATE INDEX idx_dpengadaan_barang         ON detail_pengadaan (idbarang);
CREATE INDEX idx_dpengadaan_pengadaan      ON detail_pengadaan (idpengadaan);
CREATE INDEX idx_penerimaan_pengadaan      ON penerimaan (idpengadaan);
CREATE INDEX idx_penerimaan_user           ON penerimaan (iduser);
CREATE INDEX idx_dpenerimaan_penerimaan    ON detail_penerimaan (idpenerimaan);
CREATE INDEX idx_dpenerimaan_barang        ON detail_penerimaan (barang_idbarang);
CREATE INDEX idx_retur_penerimaan          ON retur (idpenerimaan);
CREATE INDEX idx_retur_user                ON retur (iduser);
CREATE INDEX idx_dretur_retur              ON detail_retur (idretur);
CREATE INDEX idx_dretur_dpenerimaan        ON detail_retur (iddetail_penerimaan);
CREATE INDEX idx_kartustok_barang          ON kartu_stok (idbarang);