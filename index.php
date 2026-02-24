<?php
class Mahasiswa {

    public $nama;
    public $nim;
    public $jurusan;

    public function tampilData() {
        return "
            <table>
                <tr>
                    <td><strong>Nama</strong></td>
                    <td>: {$this->nama}</td>
                </tr>
                <tr>
                    <td><strong>NIM</strong></td>
                    <td>: {$this->nim}</td>
                </tr>
                <tr>
                    <td><strong>Jurusan</strong></td>
                    <td>: <span class='badge'>{$this->jurusan}</span></td>
                </tr>
            </table>
        ";
    }
}

if (isset($_POST['submit'])) {
    $mahasiswa1 = new Mahasiswa();
    $mahasiswa1->nama = $_POST['nama'];
    $mahasiswa1->nim = $_POST['nim'];
    $mahasiswa1->jurusan = $_POST['jurusan'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tugas 1 - Input Mahasiswa</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            padding: 35px;
            width: 420px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            color: white;
            animation: slide 0.6s ease;
        }

        @keyframes slide {
            from {opacity: 0; transform: translateY(30px);}
            to {opacity: 1; transform: translateY(0);}
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 12px;
            border: none;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            border: none;
            background: #00c6ff;
            background: linear-gradient(to right, #00c6ff, #0072ff);
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: scale(1.05);
        }

        .hasil {
            margin-top: 20px;
            padding: 15px;
            background: rgba(255,255,255,0.2);
            border-radius: 15px;
        }

        table {
            width: 100%;
            color: white;
        }

        td {
            padding: 6px 0;
        }

        .badge {
            background: #ffcc00;
            color: black;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>🎓 Form Data Mahasiswa</h2>

    <form method="POST">
        <input type="text" name="nama" placeholder="Masukkan Nama" required>
        <input type="text" name="nim" placeholder="Masukkan NIM" required>
        <input type="text" name="jurusan" placeholder="Masukkan Jurusan" required>

        <button type="submit" name="submit">Simpan & Tampilkan</button>
    </form>

    <?php if (isset($_POST['submit'])): ?>
        <div class="hasil">
            <h3>✨ Data Berhasil Disimpan</h3>
            <?php echo $mahasiswa1->tampilData(); ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>