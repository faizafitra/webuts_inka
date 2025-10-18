<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Kampus Islam</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      background: linear-gradient(135deg, #e0f2fe, #bfdbfe);
      font-family: "Poppins", sans-serif;
      color: #0f172a;
      margin: 0;
      padding: 0;
    }
    .container {
      width: 85%;
      margin: 80px auto;
      background: #ffffff;
      border-radius: 18px;
      padding: 40px;
      box-shadow: 0 8px 20px rgba(0, 0, 50, 0.1);
      text-align: center;
    }
    h1 {
      color: #1e3a8a;
      font-size: 2.5rem;
      margin-bottom: 10px;
    }
    h2 {
      color: #2563eb;
      font-weight: 500;
      margin-bottom: 25px;
    }
    p {
      color: #334155;
      font-size: 1rem;
    }
    .btn {
      display: inline-block;
      padding: 12px 22px;
      margin: 10px;
      text-decoration: none;
      border-radius: 8px;
      font-weight: bold;
      transition: all 0.3s ease;
      color: white;
    }
    .btn-add {
      background-color: #2563eb;
    }
    .btn-home {
      background-color: #1d4ed8;
    }
    .btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    }
    footer {
      margin-top: 40px;
      font-size: 0.9rem;
      color: #64748b;
    }
    .quote {
      font-style: italic;
      color: #0369a1;
      margin-top: 15px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2> Assalamu'alaikum Warahmatullahi Wabarakatuh </h2>
    <h1> Selamat datang di dashboard Stikom El Rahmi</h1>
    <p>Selamat datang di portal pembelajaran </p>
    
    <div style="margin-top: 40px;">
      <a href="mahasiswa/index.php" class="btn btn-add">📘 Kelola Mahasiswa</a>
      <a href="matakuliah/index.php" class="btn btn-home">📖 Kelola Mata Kuliah</a>
    </div>

    <div class="quote">
      “Ilmu adalah cahaya, dan cahaya tidak akan diberikan kepada hati yang gelap.”  
      <br>~ Imam Asy-Syafi’i 
    </div>

    <footer>
      <p>inka2025 </p>
    </footer>
  </div>
</body>
</html>