-- p21_jawaban.sql
-- Worksheet P21: SQL Query
-- Hanafi Raihan Firmansyah Putra, 25523052, kelas C

-- ============================================================
-- BAGIAN 1: SELECT, WHERE, dan ORDER BY (database hr)
-- ============================================================
USE hr;

-- 1A.1 (45 baris)
SELECT first_name, last_name, email
FROM employees
WHERE department_id = 50
ORDER BY last_name ASC;

-- 1A.2 (25 baris)
SELECT last_name, salary, salary * 12 AS gaji_setahun
FROM employees
WHERE salary BETWEEN 5000 AND 8000
ORDER BY gaji_setahun DESC;

-- 1A.3 (33 baris)
SELECT last_name
FROM employees
WHERE last_name LIKE '_a%';

-- 1A.4 (13 baris)
SELECT last_name, job_id, hire_date
FROM employees
WHERE job_id IN ('ST_CLERK', 'SH_CLERK')
  AND hire_date BETWEEN '1998-01-01' AND '1998-12-31'
ORDER BY hire_date ASC;

-- 1A.4, bentuk lain dengan >= dan <=
SELECT last_name, job_id, hire_date
FROM employees
WHERE job_id IN ('ST_CLERK', 'SH_CLERK')
  AND hire_date >= '1998-01-01'
  AND hire_date <= '1998-12-31'
ORDER BY hire_date ASC;

-- 1A.5 (3 baris)
SELECT DISTINCT job_id
FROM employees
WHERE department_id = 50;

-- 1A.6 (11 baris)
SELECT last_name, salary, commission_pct
FROM employees
WHERE commission_pct >= 0.3
ORDER BY commission_pct DESC, last_name ASC;

-- 1B.a (0 baris)
SELECT last_name FROM employees
WHERE commission_pct = NULL;

-- 1B.b (35 baris)
SELECT last_name FROM employees
WHERE department_id = 80
   OR department_id = 50
  AND salary > 8000;

-- 1B.c (21 baris)
SELECT last_name FROM employees
WHERE (department_id = 80
   OR department_id = 50)
  AND salary > 8000;

-- 1B.d (103 baris)
SELECT last_name FROM employees
WHERE department_id NOT IN (10, 20);

-- ============================================================
-- BAGIAN 2: Fungsi agregat, GROUP BY, dan HAVING (database hr)
-- ============================================================

-- 2A.1 (45 pegawai, total 156400.00, rata-rata 3475.56)
SELECT COUNT(*) AS jumlah_pegawai,
       SUM(salary) AS total_gaji,
       ROUND(AVG(salary), 2) AS rata_gaji
FROM employees
WHERE department_id = 50;

-- 2A.2 (19 baris)
SELECT job_id, COUNT(*) AS jumlah_pegawai
FROM employees
GROUP BY job_id
ORDER BY jumlah_pegawai DESC;

-- 2A.3 (4 baris)
SELECT department_id,
       COUNT(*) AS jumlah_pegawai,
       ROUND(AVG(salary), 2) AS rata_gaji
FROM employees
GROUP BY department_id
HAVING COUNT(*) > 5;

-- 2A.4 (14 baris)
SELECT manager_id, COUNT(*) AS jumlah_bawahan
FROM employees
WHERE manager_id IS NOT NULL
GROUP BY manager_id
HAVING COUNT(*) >= 5;

-- 2A.5 (107, 35, 11)
SELECT COUNT(*) AS total_baris,
       COUNT(commission_pct) AS punya_komisi,
       COUNT(DISTINCT department_id) AS jumlah_departemen
FROM employees;

-- 2B.a, setelah diperbaiki
SELECT department_id, COUNT(*)
FROM employees
GROUP BY department_id;

-- 2B.b, setelah diperbaiki
SELECT department_id, AVG(salary)
FROM employees
GROUP BY department_id
HAVING AVG(salary) > 8000;

-- 2B.c, setelah diperbaiki
SELECT department_id, job_id, SUM(salary)
FROM employees
GROUP BY department_id, job_id;

-- 2C (4 baris)
SELECT department_id, COUNT(*) AS jumlah
FROM employees
WHERE salary >= 5000
GROUP BY department_id
HAVING COUNT(*) >= 3
ORDER BY jumlah DESC;

-- ============================================================
-- BAGIAN 3: JOIN dan subquery (database hr)
-- ============================================================

-- 3A.1 (5 baris)
SELECT e.last_name, j.job_title, e.salary
FROM employees e
JOIN jobs j ON e.job_id = j.job_id
WHERE e.department_id = 60;

-- 3A.2 (18 baris)
SELECT e.last_name, d.department_name, l.city
FROM employees e
JOIN departments d ON e.department_id = d.department_id
JOIN locations l ON d.location_id = l.location_id
WHERE l.city = 'Seattle';

-- 3A.3 (4 baris)
SELECT d.department_name, l.city, c.country_name
FROM departments d
JOIN locations l ON d.location_id = l.location_id
JOIN countries c ON l.country_id = c.country_id
WHERE c.country_name <> 'United States of America';

-- 3A.4 (16 baris)
SELECT d.department_name
FROM departments d
LEFT JOIN employees e ON d.department_id = e.department_id
WHERE e.employee_id IS NULL;

-- 3A.5 (27 baris)
SELECT d.department_name, COUNT(e.employee_id) AS jumlah_pegawai
FROM departments d
LEFT JOIN employees e ON d.department_id = e.department_id
GROUP BY d.department_id, d.department_name;

-- 3A.6 (5 baris)
SELECT e.last_name AS pegawai, m.last_name AS atasan
FROM employees e
JOIN employees m ON e.manager_id = m.employee_id
WHERE e.department_id = 60;

-- 3B.1 (51 baris)
SELECT last_name, salary
FROM employees
WHERE salary > (SELECT AVG(salary) FROM employees);

-- 3B.2 (33 baris)
SELECT last_name
FROM employees
WHERE department_id = (
        SELECT department_id
        FROM employees
        WHERE last_name = 'Zlotkey'
      )
  AND last_name <> 'Zlotkey';

-- 3B.3 (18 baris)
SELECT last_name
FROM employees
WHERE department_id IN (
        SELECT department_id
        FROM departments
        WHERE location_id IN (
                SELECT location_id
                FROM locations
                WHERE city = 'Seattle'
              )
      );

-- 3B.4 (23 baris)
SELECT last_name, salary
FROM employees
WHERE salary > ALL (
        SELECT salary
        FROM employees
        WHERE department_id = 60
      );

-- 3C, setelah diperbaiki (= menjadi IN)
SELECT last_name
FROM employees
WHERE department_id IN (
        SELECT department_id
        FROM departments
        WHERE location_id = 1700
      );

-- 3D langkah 1 (6461.68)
SELECT ROUND(AVG(salary), 2) AS rata_semua
FROM employees;

-- 3D langkah 2 (11 baris)
SELECT d.department_name, ROUND(AVG(e.salary), 2) AS rata_gaji
FROM employees e
JOIN departments d ON e.department_id = d.department_id
GROUP BY d.department_id, d.department_name;

-- 3D langkah 3 (7 baris)
SELECT d.department_name, ROUND(AVG(e.salary), 2) AS rata_gaji
FROM employees e
JOIN departments d ON e.department_id = d.department_id
GROUP BY d.department_id, d.department_name
HAVING AVG(e.salary) > (SELECT AVG(salary) FROM employees)
ORDER BY rata_gaji DESC;

-- ============================================================
-- BAGIAN 4: Query untuk PustakaUII
-- ============================================================
USE pustakauii;

-- 4A.1 (3 baris)
SELECT b.judul, p.tanggal_pinjam
FROM anggota a
JOIN peminjaman p ON a.anggota_id = p.anggota_id
JOIN detail_peminjaman dp ON p.peminjaman_id = dp.peminjaman_id
JOIN buku b ON dp.buku_id = b.buku_id
WHERE a.nama = 'Rina';

-- 4A.2 (6 baris)
SELECT pg.nama, COUNT(*) AS jumlah_dipinjam
FROM pengarang pg
JOIN buku_pengarang bp ON pg.pengarang_id = bp.pengarang_id
JOIN buku b ON bp.buku_id = b.buku_id
JOIN detail_peminjaman dp ON b.buku_id = dp.buku_id
GROUP BY pg.pengarang_id, pg.nama
ORDER BY jumlah_dipinjam DESC;

-- 4B.1 (2 baris)
SELECT b.judul, a.nama, p.tanggal_jatuh_tempo
FROM detail_peminjaman dp
JOIN peminjaman p ON dp.peminjaman_id = p.peminjaman_id
JOIN anggota a ON p.anggota_id = a.anggota_id
JOIN buku b ON dp.buku_id = b.buku_id
WHERE dp.tanggal_kembali IS NULL;

-- 4B.2 (2 baris)
SELECT b.judul
FROM buku b
LEFT JOIN detail_peminjaman dp ON b.buku_id = dp.buku_id
WHERE dp.peminjaman_id IS NULL;

-- 4B.3 (3 baris)
SELECT a.nama, SUM(dp.denda) AS total_denda
FROM anggota a
JOIN peminjaman p ON a.anggota_id = p.anggota_id
JOIN detail_peminjaman dp ON p.peminjaman_id = dp.peminjaman_id
GROUP BY a.anggota_id, a.nama
HAVING SUM(dp.denda) > 0
ORDER BY total_denda DESC;

-- 4B.4 (2 baris)
SELECT a.nama
FROM anggota a
LEFT JOIN kartu k ON a.anggota_id = k.anggota_id
WHERE k.kartu_id IS NULL;

-- 4B.5 (2 baris)
SELECT b.judul, COUNT(bp.pengarang_id) AS jumlah_pengarang
FROM buku b
JOIN buku_pengarang bp ON b.buku_id = bp.buku_id
GROUP BY b.buku_id, b.judul
HAVING COUNT(bp.pengarang_id) > 1;

-- 4B.6 (2 baris)
SELECT judul, jumlah_eksemplar
FROM buku
WHERE jumlah_eksemplar > (SELECT AVG(jumlah_eksemplar) FROM buku);

-- 4B.7 (3 baris)
SELECT nama
FROM anggota
WHERE anggota_id IN (
  SELECT anggota_id
  FROM peminjaman
  WHERE peminjaman_id IN (
    SELECT peminjaman_id
    FROM detail_peminjaman
    WHERE buku_id IN (
      SELECT buku_id
      FROM buku
      WHERE kategori_id IN (
        SELECT kategori_id
        FROM kategori
        WHERE nama_kategori = 'Komputer'
      )
    )
  )
);

-- 4C.1 (tarif denda Rp1.000 per hari)
SELECT b.judul,
       DATEDIFF(dp.tanggal_kembali, p.tanggal_jatuh_tempo) AS hari_terlambat,
       dp.denda
FROM detail_peminjaman dp
JOIN peminjaman p ON dp.peminjaman_id = p.peminjaman_id
JOIN buku b ON dp.buku_id = b.buku_id
WHERE dp.tanggal_kembali > p.tanggal_jatuh_tempo;
