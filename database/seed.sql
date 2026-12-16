USE beautime_db;

-- Data awal layanan perawatan salon BeauTime
INSERT INTO layanan_treatment
(nama_layanan, deskripsi, harga, durasi_menit)
VALUES
(
    'Hair Spa',
    'Perawatan rambut dan kulit kepala',
    85000,
    60
),
(
    'Facial Treatment',
    'Perawatan dan pembersihan kulit wajah',
    100000,
    60
),
(
    'Creambath',
    'Perawatan rambut dengan pijatan kepala',
    65000,
    45
),
(
    'Nail Art',
    'Perawatan dan dekorasi kuku',
    75000,
    60
),
(
    'Haircut',
    'Potong rambut sesuai pilihan pelanggan',
    50000,
    30
),
(
    'Hair Coloring',
    'Pewarnaan rambut sesuai pilihan pelanggan',
    200000,
    120
);