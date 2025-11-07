<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Mahasiswa</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-card {
            background: #fff;
            padding: 40px 50px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }

        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid #4f9ae8;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .profile-img:hover {
            transform: scale(1.05);
        }

        h1 {
            font-size: 24px;
            color: #333;
            margin-bottom: 10px;
        }

        p {
            font-size: 18px;
            margin: 5px 0;
            color: #555;
        }

        .info-box {
            background: #f4f6f8;
            margin-top: 20px;
            border-radius: 12px;
            padding: 15px;
        }

        .info-item {
            margin: 10px 0;
            font-size: 16px;
        }

        span {
            font-weight: 600;
            color: #007bff;
        }

        footer {
            margin-top: 25px;
            font-size: 14px;
            color: #666;
        }
    </style>
</head>

<body>
    <div class="profile-card">
       <img src="{{ asset('images/aditya.jpg') }}" class="profile-img" alt="Aditya Yuono Pratama">

        <h1>Profil Mahasiswa</h1>

        <div class="info-box">
            <div class="info-item"> Nama: <span>{{ $nama }}</span></div>
            <div class="info-item"> Kelas: <span>{{ $kelas }}</span></div>
            <div class="info-item"> NPM: <span>{{ $npm }}</span></div>
        </div>

        <footer>Universitas Lampung — Pemrograman Web Lanjut</footer>
    </div>
</body>
</html>
