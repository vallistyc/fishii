-- SP 1: buat penjualan
CREATE OR REPLACE PROCEDURE sp_buat_penjualan(
	p_iduser INT,
	p_idmargin INT,
	OUT p_idpenjualan INT
)
LANGUAGE plpgsql
AS $$
BEGIN
	IF NOT EXISTS (
		SELECT 1 FROM margin_penjualan
		WHERE idmargin_penjualan = p_idmargin AND status = TRUE
	) THEN
		RAISE EXCEPTION 'Margin tidak ditemukan atau tidak aktif';
	END IF;

	IF NOT EXISTS (SELECT 1 FROM "user" WHERE iduser = p_iduser) THEN
		RAISE EXCEPTION 'User tidak ditemukan';
	END IF;

	INSERT INTO penjualan(created_at, subtotal_nilai, ppn, total_nilai, iduser, idmargin_penjualan)
	VALUES (NOW(), 0, 0, 0, p_iduser, p_idmargin)
	RETURNING idpenjualan INTO p_idpenjualan;
END;
$$;

-- SP 2: tambah detail penjualan
CREATE OR REPLACE PROCEDURE sp_tambah_detail_penjualan(
	p_idpenjualan INT,
	p_idbarang INT,
	p_jumlah INT
)
LANGUAGE plpgsql
AS $$
DECLARE
	v_harga_barang INT;
	v_subtotal INT;
	v_stok INT;
BEGIN
	IF p_jumlah IS NULL OR p_jumlah <= 0 THEN
		RAISE EXCEPTION 'Jumlah harus lebih dari 0';
	END IF;

	IF NOT EXISTS (SELECT 1 FROM penjualan WHERE idpenjualan = p_idpenjualan) THEN
		RAISE EXCEPTION 'Penjualan tidak ditemukan';
	END IF;

	SELECT harga INTO v_harga_barang
	FROM barang
	WHERE idbarang = p_idbarang;

	IF NOT FOUND THEN
		RAISE EXCEPTION 'Barang tidak ditemukan';
	END IF;

	-- Pengecekan awal agar pesan error jelas (pengaman utama tetap di trigger tg_stok_penjualan)
	SELECT COALESCE((SELECT stock FROM kartu_stok
	                 WHERE idbarang = p_idbarang
	                 ORDER BY idkartu_stok DESC LIMIT 1), 0)
	INTO v_stok;

	IF p_jumlah > v_stok THEN
		RAISE EXCEPTION 'Stok tidak cukup. Tersedia %, diminta %', v_stok, p_jumlah;
	END IF;

	v_subtotal := v_harga_barang * p_jumlah;

	INSERT INTO detail_penjualan(harga_satuan, jumlah, subtotal, penjualan_idpenjualan, idbarang)
	VALUES (v_harga_barang, p_jumlah, v_subtotal, p_idpenjualan, p_idbarang);
END;
$$;

-- SP 3: buat pengadaan
CREATE OR REPLACE PROCEDURE sp_buat_pengadaan(
	p_iduser INT,
	p_idvendor INT,
	OUT p_idpengadaan BIGINT
)
LANGUAGE plpgsql
AS $$
DECLARE
	v_status_vendor TEXT;
BEGIN
	SELECT status::TEXT INTO v_status_vendor
	FROM vendor
	WHERE idvendor = p_idvendor;

	IF NOT FOUND THEN
		RAISE EXCEPTION 'Vendor tidak ditemukan';
	END IF;

	-- Hanya vendor berstatus Aktif yang boleh dipakai (NonAktif dan Blacklist ditolak)
	IF v_status_vendor <> 'Aktif' THEN
		RAISE EXCEPTION 'Vendor berstatus %, pengadaan ditolak', v_status_vendor;
	END IF;

	IF NOT EXISTS (SELECT 1 FROM "user" WHERE iduser = p_iduser) THEN
		RAISE EXCEPTION 'User tidak ditemukan';
	END IF;

	INSERT INTO pengadaan("timestamp", user_iduser, status, vendor_idvendor, subtotal_nilai, ppn, total_nilai)
	VALUES (NOW(), p_iduser, TRUE, p_idvendor, 0, 0, 0)
	RETURNING idpengadaan INTO p_idpengadaan;
END;
$$;

-- SP 4: tambah detail pengadaan
CREATE OR REPLACE PROCEDURE sp_tambah_detail_pengadaan(
	p_idpengadaan BIGINT,
	p_idbarang INT,
	p_jumlah INT,
	OUT p_iddetail_pengadaan BIGINT
)
LANGUAGE plpgsql
AS $$
DECLARE
	v_harga_barang INT;
	v_status_pengadaan BOOLEAN;
BEGIN
	IF p_jumlah IS NULL OR p_jumlah <= 0 THEN
		RAISE EXCEPTION 'Jumlah harus lebih dari 0';
	END IF;

	SELECT status INTO v_status_pengadaan
	FROM pengadaan
	WHERE idpengadaan = p_idpengadaan;

	IF NOT FOUND THEN
		RAISE EXCEPTION 'Pengadaan tidak ditemukan';
	END IF;

	-- Pengadaan yang sudah dibatalkan tidak boleh ditambah detail
	IF v_status_pengadaan = FALSE THEN
		RAISE EXCEPTION 'Pengadaan % sudah dibatalkan', p_idpengadaan;
	END IF;

	SELECT harga INTO v_harga_barang
	FROM barang
	WHERE idbarang = p_idbarang;

	IF NOT FOUND THEN
		RAISE EXCEPTION 'Barang tidak ditemukan';
	END IF;

	-- sub_total diisi 0, ditimpa trigger tg_subtotal_pengadaan
	INSERT INTO detail_pengadaan(harga_satuan, jumlah, sub_total, idbarang, idpengadaan)
	VALUES (v_harga_barang, p_jumlah, 0, p_idbarang, p_idpengadaan)
	RETURNING iddetail_pengadaan INTO p_iddetail_pengadaan;
END;
$$;

-- SP 5: buat penerimaan
CREATE OR REPLACE PROCEDURE sp_buat_penerimaan(
	p_idpengadaan BIGINT,
	p_iduser INT,
	OUT p_idpenerimaan BIGINT
)
LANGUAGE plpgsql
AS $
DECLARE
	v_status_pengadaan BOOLEAN;
BEGIN
	SELECT status INTO v_status_pengadaan
	FROM pengadaan
	WHERE idpengadaan = p_idpengadaan;

	IF NOT FOUND THEN
		RAISE EXCEPTION 'Pengadaan tidak ditemukan';
	END IF;

	-- Pengadaan yang sudah dibatalkan tidak boleh diterima barangnya
	IF v_status_pengadaan = FALSE THEN
		RAISE EXCEPTION 'Pengadaan % sudah dibatalkan, penerimaan ditolak', p_idpengadaan;
	END IF;

	IF NOT EXISTS (SELECT 1 FROM "user" WHERE iduser = p_iduser) THEN
		RAISE EXCEPTION 'User tidak ditemukan';
	END IF;

	INSERT INTO penerimaan(created_at, status, idpengadaan, iduser)
	VALUES (NOW(), TRUE, p_idpengadaan, p_iduser)
	RETURNING idpenerimaan INTO p_idpenerimaan;
END;
$;

-- SP 6: tambah detail penerimaan
CREATE OR REPLACE PROCEDURE sp_tambah_detail_penerimaan(
	p_idpenerimaan BIGINT,
	p_idbarang INT,
	p_jumlah INT,
	p_harga INT
)
LANGUAGE plpgsql
AS $$
DECLARE
	v_idpengadaan BIGINT;
	v_status_penerimaan BOOLEAN;
	v_dipesan INT;
	v_sudah_diterima INT;
BEGIN
	IF p_jumlah IS NULL OR p_jumlah <= 0 OR p_harga IS NULL OR p_harga < 0 THEN
		RAISE EXCEPTION 'Jumlah harus lebih dari 0 dan harga tidak boleh negatif';
	END IF;

	-- Cari pengadaan asal penerimaan ini
	SELECT idpengadaan, status INTO v_idpengadaan, v_status_penerimaan
	FROM penerimaan
	WHERE idpenerimaan = p_idpenerimaan;

	IF NOT FOUND THEN
		RAISE EXCEPTION 'Penerimaan tidak ditemukan';
	END IF;

	-- Penerimaan yang sudah dibatalkan tidak boleh ditambah detail
	IF v_status_penerimaan = FALSE THEN
		RAISE EXCEPTION 'Penerimaan % sudah dibatalkan', p_idpenerimaan;
	END IF;

	-- Jumlah yang dipesan untuk barang ini di pengadaan tersebut
	SELECT COALESCE(SUM(jumlah), 0) INTO v_dipesan
	FROM detail_pengadaan
	WHERE idpengadaan = v_idpengadaan AND idbarang = p_idbarang;

	IF v_dipesan = 0 THEN
		RAISE EXCEPTION 'Barang tidak ada di pengadaan ini';
	END IF;

	-- Jumlah yang sudah diterima sebelumnya (hanya penerimaan aktif dari pengadaan yang sama)
	SELECT COALESCE(SUM(d.jumlah_terima), 0) INTO v_sudah_diterima
	FROM detail_penerimaan d
	JOIN penerimaan p ON p.idpenerimaan = d.idpenerimaan
	WHERE p.idpengadaan = v_idpengadaan
	  AND p.status = TRUE
	  AND d.barang_idbarang = p_idbarang;

	IF v_sudah_diterima + p_jumlah > v_dipesan THEN
		RAISE EXCEPTION 'Penerimaan melebihi pesanan. Dipesan %, sudah diterima %, input %',
			v_dipesan, v_sudah_diterima, p_jumlah;
	END IF;

	-- sub_total_terima diisi 0, ditimpa trigger tg_subtotal_penerimaan. kartu_stok diisi trigger tg_barang_masuk
	INSERT INTO detail_penerimaan(idpenerimaan, barang_idbarang, jumlah_terima, harga_satuan_terima, sub_total_terima)
	VALUES (p_idpenerimaan, p_idbarang, p_jumlah, p_harga, 0);
END;
$$;

-- SP 7: buat retur
CREATE OR REPLACE PROCEDURE sp_buat_retur(
	p_idpenerimaan BIGINT,
	p_iduser INT,
	OUT p_idretur BIGINT
)
LANGUAGE plpgsql
AS $$
DECLARE
	v_status_penerimaan BOOLEAN;
BEGIN
	SELECT status INTO v_status_penerimaan
	FROM penerimaan
	WHERE idpenerimaan = p_idpenerimaan;

	IF NOT FOUND THEN
		RAISE EXCEPTION 'Penerimaan tidak ditemukan';
	END IF;

	-- Penerimaan yang sudah dibatalkan tidak boleh diretur
	IF v_status_penerimaan = FALSE THEN
		RAISE EXCEPTION 'Penerimaan % sudah dibatalkan, retur ditolak', p_idpenerimaan;
	END IF;

	IF NOT EXISTS (SELECT 1 FROM "user" WHERE iduser = p_iduser) THEN
		RAISE EXCEPTION 'User tidak ditemukan';
	END IF;

	INSERT INTO retur(created_at, idpenerimaan, iduser)
	VALUES (NOW(), p_idpenerimaan, p_iduser)
	RETURNING idretur INTO p_idretur;
END;
$$;

-- SP 8: tambah detail retur
CREATE OR REPLACE PROCEDURE sp_tambah_detail_retur(
	p_idretur BIGINT,
	p_iddetail_penerimaan BIGINT,
	p_jumlah INT,
	p_alasan VARCHAR
)
LANGUAGE plpgsql
AS $$
DECLARE
	v_idpenerimaan BIGINT;
	v_idbarang INT;
	v_diterima INT;
	v_sudah_retur INT;
	v_stok INT;
BEGIN
	IF p_jumlah IS NULL OR p_jumlah <= 0 THEN
		RAISE EXCEPTION 'Jumlah harus lebih dari 0';
	END IF;

	SELECT idpenerimaan INTO v_idpenerimaan
	FROM retur
	WHERE idretur = p_idretur;

	IF NOT FOUND THEN
		RAISE EXCEPTION 'Retur tidak ditemukan';
	END IF;

	-- Barang yang diretur harus berasal dari penerimaan yang sama dengan header retur
	SELECT barang_idbarang, jumlah_terima INTO v_idbarang, v_diterima
	FROM detail_penerimaan
	WHERE iddetail_penerimaan = p_iddetail_penerimaan
	  AND idpenerimaan = v_idpenerimaan;

	IF NOT FOUND THEN
		RAISE EXCEPTION 'Barang tidak ada pada penerimaan retur ini';
	END IF;

	SELECT COALESCE(SUM(jumlah), 0) INTO v_sudah_retur
	FROM detail_retur
	WHERE iddetail_penerimaan = p_iddetail_penerimaan;

	IF v_sudah_retur + p_jumlah > v_diterima THEN
		RAISE EXCEPTION 'Retur melebihi jumlah diterima. Diterima %, sudah diretur %, input %',
			v_diterima, v_sudah_retur, p_jumlah;
	END IF;

	-- Pengecekan awal agar pesan error jelas (pengaman utama tetap di trigger tg_stok_retur)
	SELECT COALESCE((SELECT stock FROM kartu_stok
	                 WHERE idbarang = v_idbarang
	                 ORDER BY idkartu_stok DESC LIMIT 1), 0)
	INTO v_stok;

	IF p_jumlah > v_stok THEN
		RAISE EXCEPTION 'Stok tidak cukup untuk retur. Tersedia %, diminta %', v_stok, p_jumlah;
	END IF;

	INSERT INTO detail_retur(jumlah, alasan, idretur, iddetail_penerimaan)
	VALUES (p_jumlah, p_alasan, p_idretur, p_iddetail_penerimaan);
END;
$$;

-- SP 9: tambah margin penjualan
CREATE OR REPLACE PROCEDURE sp_tambah_margin_penjualan(
	p_iduser INT,
	p_persen DOUBLE PRECISION,
	OUT p_idmargin INT
)
LANGUAGE plpgsql
AS $$
BEGIN
	-- Cek ID User
	IF NOT EXISTS (SELECT 1 FROM "user" WHERE iduser = p_iduser) THEN
		RAISE EXCEPTION 'User % tidak ditemukan', p_iduser;
	END IF;

	-- Cek inputan persen margin
	IF p_persen IS NULL OR p_persen < 0 THEN
		RAISE EXCEPTION 'Persen margin harus lebih dari atau sama dengan 0';
	END IF;

	-- INSERT margin penjualan
	INSERT INTO margin_penjualan(created_at, persen, iduser, status)
	VALUES (NOW(), p_persen, p_iduser, TRUE)
	RETURNING idmargin_penjualan INTO p_idmargin;
END;
$$;

-- SP 10: hapus margin penjualan
CREATE OR REPLACE PROCEDURE sp_hapus_margin_penjualan(
	p_idmargin INT
)
LANGUAGE plpgsql
AS $$
DECLARE
	v_status BOOLEAN;
BEGIN
	-- Ambil status margin sekaligus cek keberadaannya
	SELECT status INTO v_status
	FROM margin_penjualan
	WHERE idmargin_penjualan = p_idmargin;

	IF NOT FOUND THEN
		RAISE EXCEPTION 'Id Margin % tidak tersedia', p_idmargin;
	END IF;

	IF v_status = TRUE THEN
		RAISE EXCEPTION 'Margin Penjualan % masih aktif, tidak bisa dihapus. Silahkan nonaktifkan terlebih dahulu', p_idmargin;
	END IF;

	-- Margin yang sudah dipakai penjualan tidak boleh dihapus (FK penjualan)
	IF EXISTS (SELECT 1 FROM penjualan WHERE idmargin_penjualan = p_idmargin) THEN
		RAISE EXCEPTION 'Margin Penjualan % sudah dipakai pada penjualan, tidak bisa dihapus', p_idmargin;
	END IF;

	DELETE FROM margin_penjualan WHERE idmargin_penjualan = p_idmargin;
END;
$$;

-- SP 11: ubah status margin penjualan
CREATE OR REPLACE PROCEDURE sp_ubah_status_margin_penjualan(
	p_idmargin INT,
	p_status BOOLEAN
)
LANGUAGE plpgsql
AS $$
DECLARE
	v_status BOOLEAN;
BEGIN
	-- Ambil status margin sekaligus cek keberadaannya
	SELECT status INTO v_status
	FROM margin_penjualan
	WHERE idmargin_penjualan = p_idmargin;

	IF NOT FOUND THEN
		RAISE EXCEPTION 'Id Margin % tidak tersedia', p_idmargin;
	END IF;

	IF v_status = p_status THEN
		RAISE EXCEPTION 'Status margin penjualan % sudah %', p_idmargin,
			CASE WHEN p_status THEN 'Aktif' ELSE 'Nonaktif' END;
	END IF;

	UPDATE margin_penjualan
	SET status = p_status
	WHERE idmargin_penjualan = p_idmargin;
END;
$$;

-- SP 12: ubah status pengadaan (TRUE = aktif, FALSE = batal)
CREATE OR REPLACE PROCEDURE sp_ubah_status_pengadaan(
	p_idpengadaan BIGINT,
	p_status BOOLEAN
)
LANGUAGE plpgsql
AS $$
DECLARE
	v_status BOOLEAN;
	v_status_vendor TEXT;
BEGIN
	SELECT p.status, v.status::TEXT INTO v_status, v_status_vendor
	FROM pengadaan p
	JOIN vendor v ON v.idvendor = p.vendor_idvendor
	WHERE p.idpengadaan = p_idpengadaan
	FOR UPDATE OF p;

	IF NOT FOUND THEN
		RAISE EXCEPTION 'Pengadaan % tidak tersedia', p_idpengadaan;
	END IF;

	IF v_status = p_status THEN
		RAISE EXCEPTION 'Status pengadaan % sudah %', p_idpengadaan,
			CASE WHEN p_status THEN 'Aktif' ELSE 'Batal' END;
	END IF;

	IF p_status = FALSE THEN
		-- Pembatalan: semua penerimaan aktif harus dibatalkan dulu
		IF EXISTS (SELECT 1 FROM penerimaan
		           WHERE idpengadaan = p_idpengadaan AND status = TRUE) THEN
			RAISE EXCEPTION 'Pengadaan % masih memiliki penerimaan aktif, batalkan penerimaan terlebih dahulu', p_idpengadaan;
		END IF;
	ELSE
		-- Aktivasi ulang: vendor harus masih Aktif
		IF v_status_vendor <> 'Aktif' THEN
			RAISE EXCEPTION 'Vendor berstatus %, pengadaan tidak bisa diaktifkan kembali', v_status_vendor;
		END IF;
	END IF;

	UPDATE pengadaan
	SET status = p_status
	WHERE idpengadaan = p_idpengadaan;
END;
$$;

-- SP 13: ubah user penerimaan
CREATE OR REPLACE PROCEDURE sp_ubah_iduser_penerimaan(
	p_idpenerimaan BIGINT,
	p_iduser INT
)
LANGUAGE plpgsql
AS $$
BEGIN
	IF NOT EXISTS (SELECT 1 FROM penerimaan WHERE idpenerimaan = p_idpenerimaan) THEN
		RAISE EXCEPTION 'Penerimaan % tidak tersedia', p_idpenerimaan;
	END IF;

	IF NOT EXISTS (SELECT 1 FROM "user" WHERE iduser = p_iduser) THEN
		RAISE EXCEPTION 'User % tidak valid', p_iduser;
	END IF;

	UPDATE penerimaan
	SET iduser = p_iduser
	WHERE idpenerimaan = p_idpenerimaan;
END;
$$;

-- SP 14: batalkan penerimaan (stok dikurangi lewat kartu_stok, status jadi FALSE)
CREATE OR REPLACE PROCEDURE sp_batalkan_penerimaan(
	p_idpenerimaan BIGINT
)
LANGUAGE plpgsql
AS $$
DECLARE
	v_status BOOLEAN;
	r RECORD;
	v_stok INT;
BEGIN
	SELECT status INTO v_status
	FROM penerimaan
	WHERE idpenerimaan = p_idpenerimaan
	FOR UPDATE;

	IF NOT FOUND THEN
		RAISE EXCEPTION 'Penerimaan % tidak tersedia', p_idpenerimaan;
	END IF;

	IF v_status = FALSE THEN
		RAISE EXCEPTION 'Penerimaan % sudah dibatalkan', p_idpenerimaan;
	END IF;

	IF EXISTS (SELECT 1 FROM retur WHERE idpenerimaan = p_idpenerimaan) THEN
		RAISE EXCEPTION 'Penerimaan % sudah memiliki retur, tidak bisa dibatalkan', p_idpenerimaan;
	END IF;

	FOR r IN
		SELECT barang_idbarang, jumlah_terima
		FROM detail_penerimaan
		WHERE idpenerimaan = p_idpenerimaan
	LOOP
		SELECT COALESCE((SELECT stock FROM kartu_stok
		                 WHERE idbarang = r.barang_idbarang
		                 ORDER BY idkartu_stok DESC LIMIT 1), 0)
		INTO v_stok;

		IF v_stok < r.jumlah_terima THEN
			RAISE EXCEPTION 'Stok barang % tidak cukup untuk pembatalan. Tersedia %, dibutuhkan %',
				r.barang_idbarang, v_stok, r.jumlah_terima;
		END IF;

		INSERT INTO kartu_stok(jenis_transaksi, masuk, keluar, stock, idtransaksi, idbarang)
		VALUES ('Penerimaan', 0, r.jumlah_terima, v_stok - r.jumlah_terima,
		        p_idpenerimaan, r.barang_idbarang);
	END LOOP;

	UPDATE penerimaan
	SET status = FALSE
	WHERE idpenerimaan = p_idpenerimaan;
END;
$$;

-- SP 15: ubah status penerimaan (hanya boleh membatalkan, lewat sp_batalkan_penerimaan)
CREATE OR REPLACE PROCEDURE sp_ubah_status_penerimaan(
	p_idpenerimaan BIGINT,
	p_status BOOLEAN
)
LANGUAGE plpgsql
AS $$
DECLARE
	v_status BOOLEAN;
BEGIN
	SELECT status INTO v_status
	FROM penerimaan
	WHERE idpenerimaan = p_idpenerimaan;

	IF NOT FOUND THEN
		RAISE EXCEPTION 'Penerimaan % tidak tersedia', p_idpenerimaan;
	END IF;

	IF v_status = p_status THEN
		RAISE EXCEPTION 'Status penerimaan % sudah %', p_idpenerimaan,
			CASE WHEN p_status THEN 'Aktif' ELSE 'Batal' END;
	END IF;

	-- Penerimaan batal tidak diaktifkan lagi agar kartu_stok tidak tercampur
	IF p_status = TRUE THEN
		RAISE EXCEPTION 'Penerimaan % sudah dibatalkan dan tidak bisa diaktifkan kembali, buat penerimaan baru', p_idpenerimaan;
	END IF;

	CALL sp_batalkan_penerimaan(p_idpenerimaan);
END;
$$;

-- SP 16: hapus pengadaan (hapus fisik, hanya pengadaan batal tanpa penerimaan)
CREATE OR REPLACE PROCEDURE sp_hapus_pengadaan(
	p_idpengadaan BIGINT
)
LANGUAGE plpgsql
AS $$
DECLARE
	v_status BOOLEAN;
BEGIN
	SELECT status INTO v_status
	FROM pengadaan
	WHERE idpengadaan = p_idpengadaan
	FOR UPDATE;

	IF NOT FOUND THEN
		RAISE EXCEPTION 'Pengadaan % tidak tersedia', p_idpengadaan;
	END IF;

	IF v_status = TRUE THEN
		RAISE EXCEPTION 'Pengadaan % masih aktif, tidak bisa dihapus. Silahkan batalkan terlebih dahulu', p_idpengadaan;
	END IF;

	IF EXISTS (SELECT 1 FROM penerimaan WHERE idpengadaan = p_idpengadaan) THEN
		RAISE EXCEPTION 'Pengadaan % sudah memiliki riwayat penerimaan, tidak bisa dihapus', p_idpengadaan;
	END IF;

	-- detail_pengadaan ikut terhapus (ON DELETE CASCADE)
	DELETE FROM pengadaan WHERE idpengadaan = p_idpengadaan;
END;
$$;

-- SP 17: hapus penerimaan (hapus fisik, hanya penerimaan batal tanpa retur)
CREATE OR REPLACE PROCEDURE sp_hapus_penerimaan(
	p_idpenerimaan BIGINT
)
LANGUAGE plpgsql
AS $$
DECLARE
	v_status BOOLEAN;
BEGIN
	SELECT status INTO v_status
	FROM penerimaan
	WHERE idpenerimaan = p_idpenerimaan
	FOR UPDATE;

	IF NOT FOUND THEN
		RAISE EXCEPTION 'Penerimaan % tidak tersedia', p_idpenerimaan;
	END IF;

	IF v_status = TRUE THEN
		RAISE EXCEPTION 'Penerimaan % masih aktif, tidak bisa dihapus. Silahkan batalkan terlebih dahulu', p_idpenerimaan;
	END IF;

	IF EXISTS (SELECT 1 FROM retur WHERE idpenerimaan = p_idpenerimaan) THEN
		RAISE EXCEPTION 'Penerimaan % memiliki riwayat retur, tidak bisa dihapus', p_idpenerimaan;
	END IF;

	-- detail_penerimaan ikut terhapus (ON DELETE CASCADE). Riwayat kartu_stok tetap disimpan.
	DELETE FROM penerimaan WHERE idpenerimaan = p_idpenerimaan;
END;
$$;

-- SP 18: ubah jumlah detail pengadaan
-- Syarat: pengadaan aktif, total pesanan barang tidak boleh lebih kecil dari yang sudah diterima
CREATE OR REPLACE PROCEDURE sp_ubah_detail_pengadaan(
	p_iddetail_pengadaan BIGINT,
	p_jumlah INT
)
LANGUAGE plpgsql
AS $$
DECLARE
	v_idpengadaan BIGINT;
	v_idbarang INT;
	v_status BOOLEAN;
	v_lain INT;
	v_diterima INT;
BEGIN
	-- Cek jumlah barang tidak boleh null atau kurang dari sama dengan 0
	IF p_jumlah IS NULL OR p_jumlah <= 0 THEN
		RAISE EXCEPTION 'Jumlah harus lebih dari 0';
	END IF;

	-- Mengambil variabel 
	-- FOR UPDATE OF d mencegah redundansi manipulasi data yang berjalan bersama
	SELECT d.idpengadaan, d.idbarang, p.status
	INTO v_idpengadaan, v_idbarang, v_status
	FROM detail_pengadaan d
	JOIN pengadaan p ON p.idpengadaan = d.idpengadaan
	WHERE d.iddetail_pengadaan = p_iddetail_pengadaan
	FOR UPDATE OF d;

	-- Cek apakah id detail pengadaan tersedia
	IF NOT FOUND THEN
		RAISE EXCEPTION 'Detail pengadaan % tidak tersedia', p_iddetail_pengadaan;
	END IF;

	-- Cek status detail pengadaan, apabila false maka artinya detail pengadaan sudah dibatalkan dan tidak bisa diubah
	IF v_status = FALSE THEN
		RAISE EXCEPTION 'Pengadaan % sudah dibatalkan, detail tidak bisa diubah', v_idpengadaan;
	END IF;

	-- Menjumlahkan pesanan barang dengan id yang sama pada baris yang berbeda ke v_lain
	-- Contoh : pada baris A1 dan A2 sama-sama memesan ikan nila dengan JUMLAH yang berbeda
	SELECT COALESCE(SUM(jumlah), 0) INTO v_lain
	FROM detail_pengadaan
	WHERE idpengadaan = v_idpengadaan AND idbarang = v_idbarang
	  AND iddetail_pengadaan <> p_iddetail_pengadaan;

	-- Mengecek total barang yang telah diterima dari barang yang ada pada suatu pengadaan
	SELECT COALESCE(SUM(dp.jumlah_terima), 0) INTO v_diterima
	FROM detail_penerimaan dp
	JOIN penerimaan pn ON pn.idpenerimaan = dp.idpenerimaan
	WHERE pn.idpengadaan = v_idpengadaan AND pn.status = TRUE
	  AND dp.barang_idbarang = v_idbarang;

	-- cek memastikan jumlah pengadaan yang diinput tidak kurang dari jumlah yang diterima
	-- Contoh : barang diterima 100 admin mengedit detail pengadaan menjadi 50. Apabila tidak dicek, maka data menjadi absurd
	-- Sudah diterima 100 kok yang di detail pengadaan bilang klo kita cuma pesen 50? 50 nya lagi give away?
	IF v_lain + p_jumlah < v_diterima THEN
		RAISE EXCEPTION 'Jumlah pesanan tidak boleh kurang dari yang sudah diterima (%)', v_diterima;
	END IF;

	-- sub_total diisi 0, ditimpa trigger tg_subtotal_pengadaan
	UPDATE detail_pengadaan
	SET jumlah = p_jumlah, sub_total = 0
	WHERE iddetail_pengadaan = p_iddetail_pengadaan;
END;
$$;

-- SP 19: hapus detail pengadaan
-- Syarat: pengadaan aktif, sisa pesanan barang tidak boleh lebih kecil dari yang sudah diterima
CREATE OR REPLACE PROCEDURE sp_hapus_detail_pengadaan(
	p_iddetail_pengadaan BIGINT
)
LANGUAGE plpgsql
AS $$
DECLARE
	v_idpengadaan BIGINT;
	v_idbarang INT;
	v_status BOOLEAN;
	v_lain INT;
	v_diterima INT;
BEGIN
	-- Mengambil variable2
	SELECT d.idpengadaan, d.idbarang, p.status
	INTO v_idpengadaan, v_idbarang, v_status
	FROM detail_pengadaan d
	JOIN pengadaan p ON p.idpengadaan = d.idpengadaan
	WHERE d.iddetail_pengadaan = p_iddetail_pengadaan
	FOR UPDATE OF d;

	-- cek detail pengadaan
	IF NOT FOUND THEN
		RAISE EXCEPTION 'Detail pengadaan % tidak tersedia', p_iddetail_pengadaan;
	END IF;

	-- Cek status pengadaan
	IF v_status = FALSE THEN
		RAISE EXCEPTION 'Pengadaan % sudah dibatalkan, detail tidak bisa dihapus', v_idpengadaan;
	END IF;

	-- Menghitung jumlah dari suatu pengadaan barang tertentu pada dua row yang berbeda
	-- Contoh : dua row detail pengadaaan bisa saja terisi dengan idbarang yang sama namun dengan JUMLAH berbeda
	SELECT COALESCE(SUM(jumlah), 0) INTO v_lain
	FROM detail_pengadaan
	WHERE idpengadaan = v_idpengadaan AND idbarang = v_idbarang
	  AND iddetail_pengadaan <> p_iddetail_pengadaan;

	-- Mengambil jumlah barang yang telah diterima dari suatu pengadaan barang dengan status aktif (pengadaan benar2 terjadi)
	SELECT COALESCE(SUM(dp.jumlah_terima), 0) INTO v_diterima
	FROM detail_penerimaan dp
	JOIN penerimaan pn ON pn.idpenerimaan = dp.idpenerimaan
	WHERE pn.idpengadaan = v_idpengadaan AND pn.status = TRUE
	  AND dp.barang_idbarang = v_idbarang;

	-- Jumlah total pengadaan barang tidak boleh kurang dari jumlah yang telah diterima
	-- Dari akumulasi jumlah pengadaan pada semua row detail pengadaan dengan id barang yang sama
	-- Perlu dipastikan bahwa setelah penghapusan satu detail pengadaan tidak akan menimbulkan keabsurdan data (total barang pengadaan lebih sedikit daripada yang diterima)
	-- Contoh : total jumlah semua detail pengadaan dengan id barang yang sama 100 dan telah diterima 50. kemudian Admin mengubah salah satu detail pengadaan hingga total jumlah id barang serupa menjadi 30. Ini tidak boleh terjadi karena akan mengabitkan keabsurdan data dan stok tidak benar-benar tercatat
	IF v_lain < v_diterima THEN
		RAISE EXCEPTION 'Barang ini sudah diterima % unit, detail tidak bisa dihapus', v_diterima;
	END IF;

	DELETE FROM detail_pengadaan WHERE iddetail_pengadaan = p_iddetail_pengadaan;
END;
$$;