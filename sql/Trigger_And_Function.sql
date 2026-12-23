-- 1. Trigger untuk Menghitung Subtotal Detail Pengadaan 
CREATE OR REPLACE FUNCTION fn_hitung_subtotal_pengadaan() RETURNS TRIGGER AS $$
BEGIN
	NEW.sub_total := NEW.harga_satuan * NEW.jumlah;
	RETURN NEW;
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS tg_subtotal_pengadaan ON detail_pengadaan;
-- BEFORE INSERT OR UPDATE: sp_ubah_detail_pengadaan (SP 18) menulis ulang jumlah dengan sub_total = 0,
-- jadi subtotal baris harus dihitung ulang saat UPDATE juga. Kalau hanya INSERT,
-- tg_update_total_pengadaan akan menjumlahkan sub_total yang masih 0 sehingga
-- subtotal_nilai, ppn, dan total_nilai pengadaan jadi 0 semua.
CREATE TRIGGER tg_subtotal_pengadaan
BEFORE INSERT OR UPDATE ON detail_pengadaan
FOR EACH ROW EXECUTE FUNCTION fn_hitung_subtotal_pengadaan();

-- 2. Trigger untuk Menghitung Subtotal Detail Penerimaan
CREATE OR REPLACE FUNCTION fn_hitung_subtotal_penerimaan() RETURNS TRIGGER AS $$
BEGIN
	NEW.sub_total_terima := NEW.harga_satuan_terima * NEW.jumlah_terima;
	RETURN NEW;
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS tg_subtotal_penerimaan ON detail_penerimaan;
CREATE TRIGGER tg_subtotal_penerimaan
BEFORE INSERT ON detail_penerimaan
FOR EACH ROW EXECUTE FUNCTION fn_hitung_subtotal_penerimaan();

-- Function 1: Helper Function untuk Menghitung ulang total nilai, subtotal nilai, dan ppn pada Table Pengadaan
CREATE OR REPLACE FUNCTION hitung_total_pengadaan(p_id BIGINT)
RETURNS VOID AS $$ 
DECLARE
	v_subtotal_nilai INT;
	v_ppn INT;
BEGIN
-- Menghitung subtotal
	SELECT COALESCE(SUM(sub_total), 0)
	INTO v_subtotal_nilai
	FROM detail_pengadaan
	WHERE idpengadaan = p_id;

-- Menghitung PPN. Menggunakan ROUND karena kolom ppn tipe datanya integer
	v_ppn := ROUND(v_subtotal_nilai * 0.11);

-- Mencocokan penghitungan total ke Tabel Pengadaan
	UPDATE pengadaan
	SET subtotal_nilai = v_subtotal_nilai,
	ppn = v_ppn,
	total_nilai = v_subtotal_nilai + v_ppn
	WHERE idpengadaan = p_id;
END;
$$ LANGUAGE plpgsql;

-- Function 2: Helper Function untuk Menghitung ulang total nilai, subtotal nilai, dan ppn pada Table Penjualan
CREATE OR REPLACE FUNCTION hitung_total_penjualan(p_id BIGINT)
RETURNS VOID AS $$ 
DECLARE
	v_subtotal_nilai INT;
	v_ppn INT;
BEGIN
-- Menghitung subtotal
	SELECT COALESCE(SUM(subtotal), 0)
	INTO v_subtotal_nilai
	FROM detail_penjualan
	WHERE penjualan_idpenjualan = p_id;

-- Menghitung PPN. Menggunakan ROUND karena kolom ppn tipe datanya integer
	v_ppn := ROUND(v_subtotal_nilai * 0.11);

-- Mencocokan penghitungan total ke Tabel Penjualan
	UPDATE penjualan
	SET subtotal_nilai = v_subtotal_nilai,
	ppn = v_ppn,
	total_nilai = v_subtotal_nilai + v_ppn
	WHERE idpenjualan = p_id;
END;
$$ LANGUAGE plpgsql;

-- 3. Trigger Update Total, PPN, dan Sub Total di Table Pengadaan
CREATE OR REPLACE FUNCTION fn_update_total_pengadaan()
RETURNS TRIGGER AS $$ 
BEGIN
	IF TG_OP = 'INSERT' THEN 
		PERFORM hitung_total_pengadaan(NEW.idpengadaan);
	
	ELSIF TG_OP = 'UPDATE' THEN
		PERFORM hitung_total_pengadaan(NEW.idpengadaan);
		
		-- Memastikan apabila idpengadaan di table detail pengadaan diganti, pengadaan lama ikut dihitung ulang
		IF OLD.idpengadaan <> NEW.idpengadaan THEN
			PERFORM hitung_total_pengadaan(OLD.idpengadaan);
		END IF;
	ELSIF TG_OP = 'DELETE' THEN
		PERFORM hitung_total_pengadaan(OLD.idpengadaan);
	END IF;

	RETURN NULL;
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS tg_update_total_pengadaan ON detail_pengadaan;
CREATE TRIGGER tg_update_total_pengadaan
AFTER INSERT OR UPDATE OR DELETE ON detail_pengadaan
FOR EACH ROW EXECUTE FUNCTION fn_update_total_pengadaan();

-- 4. Trigger Update Total, PPN, dan Sub Total di Table Penjualan
CREATE OR REPLACE FUNCTION fn_update_total_penjualan()
RETURNS TRIGGER AS $$ 
BEGIN
	IF TG_OP = 'INSERT' THEN 
		PERFORM hitung_total_penjualan(NEW.penjualan_idpenjualan);
	
	ELSIF TG_OP = 'UPDATE' THEN
		PERFORM hitung_total_penjualan(NEW.penjualan_idpenjualan);
		
		-- Memastikan apabila penjualan_idpenjualan di table detail penjualan diganti, penjualan lama ikut dihitung ulang
		IF OLD.penjualan_idpenjualan <> NEW.penjualan_idpenjualan THEN
			PERFORM hitung_total_penjualan(OLD.penjualan_idpenjualan);
		END IF;
	ELSIF TG_OP = 'DELETE' THEN
		PERFORM hitung_total_penjualan(OLD.penjualan_idpenjualan);
	END IF;

	RETURN NULL;
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS tg_update_total_penjualan ON detail_penjualan;
CREATE TRIGGER tg_update_total_penjualan
AFTER INSERT OR UPDATE OR DELETE ON detail_penjualan
FOR EACH ROW EXECUTE FUNCTION fn_update_total_penjualan();

-- 5. Trigger Catat Barang Masuk dari Penerimaan ke Kartu Stok
CREATE OR REPLACE FUNCTION fn_catat_barang_masuk() 
RETURNS TRIGGER AS $$
DECLARE 
	v_current_stok INT;
	v_jumlah_barang_diterima INT;
	v_latest_stok INT;
BEGIN
	-- Kunci per barang agar dua transaksi bersamaan tidak membaca stok yang sama
	PERFORM pg_advisory_xact_lock(NEW.barang_idbarang);

	-- Melalui Table Kartu Stok (LOG BARANG), Mengambil stok terkini dari barang(tersebut)
	SELECT COALESCE((SELECT stock
	FROM kartu_stok
	WHERE idbarang = NEW.barang_idbarang
	ORDER BY idkartu_stok DESC
	LIMIT 1), 0)
	INTO v_current_stok;

	-- Menyimpan jumlah_terima Row Detail Penerimaan yang baru ke sebuah variabel
	v_jumlah_barang_diterima := NEW.jumlah_terima;

	-- Menghitung Stok Terbaru (Latest Stock)
	v_latest_stok := v_current_stok + v_jumlah_barang_diterima;

	-- Insert baris baru ke Kartu Stok
	INSERT INTO kartu_stok(jenis_transaksi, masuk, keluar, stock, idtransaksi, created_at, idbarang)
	VALUES('Penerimaan', v_jumlah_barang_diterima, 0, v_latest_stok, NEW.idpenerimaan, NOW(), NEW.barang_idbarang);

	RETURN NULL;
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS tg_barang_masuk ON detail_penerimaan;
CREATE TRIGGER tg_barang_masuk
AFTER INSERT ON detail_penerimaan
FOR EACH ROW EXECUTE FUNCTION fn_catat_barang_masuk();

-- 6. Trigger Stok Barang Berkurang karena Diretur ke Vendor
CREATE OR REPLACE FUNCTION fn_stok_retur() RETURNS TRIGGER AS $$ 
DECLARE v_idbarang INT;
DECLARE v_current_stock INT;
DECLARE v_latest_stock INT;
BEGIN
	-- Mengambil id barang (tersebut)
	SELECT
	p.barang_idbarang
	INTO v_idbarang
	FROM detail_penerimaan p
	WHERE p.iddetail_penerimaan = NEW.iddetail_penerimaan;

	-- Kunci per barang agar dua transaksi bersamaan tidak membaca stok yang sama
	PERFORM pg_advisory_xact_lock(v_idbarang);

	-- Mengambil Stok Barang (tersebut)
	SELECT COALESCE((SELECT
	stock
	FROM kartu_stok
	WHERE idbarang = v_idbarang
	ORDER BY idkartu_stok DESC
	LIMIT 1),0)
	INTO v_current_stock;

	-- Menghitung stok terbaru
	v_latest_stock := v_current_stock - NEW.jumlah;

	-- Menolak retur apabila stok tidak mencukupi
	IF v_latest_stock < 0 THEN
		RAISE EXCEPTION 'Stok tidak cukup untuk retur. Tersedia %, diminta %', v_current_stock, NEW.jumlah;
	END IF;
	
	-- Insert ke Kartu Stok
	INSERT INTO kartu_stok(jenis_transaksi, masuk, keluar, stock, idtransaksi, idbarang, created_at)
	VALUES ('Retur', 0, NEW.jumlah, v_latest_stock, NEW.idretur, v_idbarang, NOW());

	RETURN NULL;
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS tg_stok_retur ON detail_retur;
CREATE TRIGGER tg_stok_retur
AFTER INSERT ON detail_retur
FOR EACH ROW EXECUTE FUNCTION fn_stok_retur();

-- 7. Trigger Stok Barang Berkurang karena Penjualan
CREATE OR REPLACE FUNCTION fn_stok_penjualan() RETURNS TRIGGER AS $$ 
DECLARE v_current_stock INT;
DECLARE v_latest_stock INT;
BEGIN
	-- Kunci per barang agar dua transaksi bersamaan tidak membaca stok yang sama
	PERFORM pg_advisory_xact_lock(NEW.idbarang);

	-- Mengambil Stok Barang (tersebut)
	SELECT COALESCE((SELECT
	stock
	FROM kartu_stok
	WHERE idbarang = NEW.idbarang
	ORDER BY idkartu_stok DESC
	LIMIT 1),0)
	INTO v_current_stock;

	-- Menghitung stok terbaru
	v_latest_stock := v_current_stock - NEW.jumlah;

	-- Menolak penjualan apabila stok tidak mencukupi
	IF v_latest_stock < 0 THEN
		RAISE EXCEPTION 'Stok tidak cukup. Tersedia %, diminta %', v_current_stock, NEW.jumlah;
	END IF;
	
	-- Insert ke Kartu Stok
	INSERT INTO kartu_stok(jenis_transaksi, masuk, keluar, stock, idtransaksi, idbarang, created_at)
	VALUES ('Penjualan', 0, NEW.jumlah, v_latest_stock, NEW.penjualan_idpenjualan, NEW.idbarang, NOW());

	RETURN NULL;
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS tg_stok_penjualan ON detail_penjualan;
CREATE TRIGGER tg_stok_penjualan
AFTER INSERT ON detail_penjualan
FOR EACH ROW EXECUTE FUNCTION fn_stok_penjualan();

-- 8. Menyesuaikan status margin apabila INSERT, UPDATE
CREATE OR REPLACE FUNCTION fn_update_margin_penjualan() RETURNS TRIGGER AS $$
BEGIN
    -- baris baru menjadi aktif
    UPDATE margin_penjualan
    SET status = TRUE, updated_at = NOW()
    WHERE idmargin_penjualan = NEW.idmargin_penjualan;

    -- semua margin lain dinonaktifkan
    UPDATE margin_penjualan
    SET status = FALSE, updated_at = NOW()
    WHERE idmargin_penjualan <> NEW.idmargin_penjualan
    	AND status = TRUE;

    RETURN NULL;
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS tg_margin_penjualan ON margin_penjualan;
CREATE TRIGGER tg_margin_penjualan
AFTER INSERT ON margin_penjualan
FOR EACH ROW EXECUTE FUNCTION fn_update_margin_penjualan();