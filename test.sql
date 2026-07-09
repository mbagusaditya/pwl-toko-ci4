DELIMITER $$

CREATE PROCEDURE jual_barang(
    IN kd_barang CHAR(4),
    IN jumlah INT(2)
)
BEGIN
    DECLARE _stok INT(2);

    START TRANSACTION;

    SELECT stok INTO _stok FROM barang WHERE kode_barang = kd_barang;

    IF _stok - jumlah < 0 THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Stok tidak cukup';
    ELSE
        INSERT INTO jual
            (no_jual, tanggal_jual, kode_barang, jumlah_jual) VALUES
            (NULL, NOW(), kd_barang, jumlah);
        UPDATE barang SET stok = stok - jumlah WHERE kode_barang = kd_barang;
        SELECT "Berhasil menjual";
        COMMIT;
    END IF;
END $$
