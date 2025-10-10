<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Surat PMII</title>
  <link rel="shortcut icon" href="{{ asset('img/logo_pmii.png') }}" type="image/x-icon">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Arial Narrow', Arial, sans-serif;
      background-color: #f5f5f5;
      padding: 20px;
    }

    .container {
      /* lebar F4 */
      /* tinggi F4 */
      /* ======================== */
      /* width: 210mm;
      min-height: 330mm; */
      /* lebar A4 */
      /* tinggi A4 */
      /* ======================== */
      width: 210mm;
      min-height: 260mm;
      /* ======================== */
      margin: 0 auto;
      background: white;
      padding: 20mm;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      position: relative;
    }


    .header {
      text-align: center;
      padding-bottom: 10px;
      margin-bottom: 5px;
      position: relative;
      border-bottom: 3px solid #4A90E2;
    }

    .header::after {
      content: '';
      position: absolute;
      bottom: -7px;
      left: 0;
      right: 0;
      height: 4px;
      background-color: #666;
    }

    .logo {
      position: absolute;
      left: 0;
      top: 0;
      width: auto;
      height: 120px;
    }

    .logo img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }

    .logo-rayon {
      position: absolute;
      right: 0;
      top: 0;
      width: auto;
      height: 120px;
    }

    .logo-rayon img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }

    .header-text {
      padding: 0 140px;
    }

    .org-name {
      font-size: 19px;
      color: rgb(3, 3, 200);
      font-weight: bold;
      line-height: 1;
      margin-bottom: 1px;
    }

    .org-name-english {
      font-family: 'Times New Roman';
      font-size: 14px;
      color: rgb(3, 3, 200);
      font-style: italic;
      margin-bottom: 1px;
    }

    .unit-name {
      font-size: 18px;
      font-weight: bold;
      color: rgb(3, 3, 200);
      line-height: 1;
    }

    .address {
      font-size: 16px;
      color: rgb(3, 3, 200);
      margin-top: 1px;
    }

    .footer-motto {
      position: absolute;
      font-family: 'Times New Roman';
      bottom: 4rem;
      left: 0;
      right: 0;
      text-align: center;
      color: rgb(3, 3, 200);
      font-size: 12;
      opacity: 70%;
      font-style: italic;
    }

    .content {
      margin-top: 30px;
      font-size: 14px
    }

    .title {
      text-align: center;
      font-size: 18px;
      font-weight: bold;
      text-decoration: underline;
      margin-bottom: 30px;
    }

    .body-text {
      text-align: justify;
      line-height: 1.5;
      font-size: 14px;
      margin-bottom: 15px;
    }

    @media print {
      body {
        background: white;
        padding: 0;
      }

      .container {
        box-shadow: none;
        padding: 15mm;
      }

      .footer-motto {
        position: absolute;
        bottom: 10mm;
      }

    }
  </style>
</head>

<body>
  <div class="container">
    <div class="header">
      <div class="logo">
        <img src="{{ asset('img/logo_pmii.png') }}" alt="Logo PMII">
      </div>
      <div class="header-text">
        <div class="org-name">RAPAT TAHUNAN ANGGOTA RAYON</div>
        <div class="org-name">PERGERAKAN MAHASISWA ISLAM INDONESIA</div>
        <div class="org-name-english">(Base Board Of Indonesian Moslem Student Movement)</div>
        <div class="unit-name">RAYON FAKULTAS TEKNIK</div>
        <div class="unit-name">KOMISARIAT UNIVERSITAS ISLAM NUSANTARA</div>
        <div class="unit-name">CABANG KOTA BANDUNG</div>
        <div class="address">Jl. Soekarno-Hatta No. 530 Kota Bandung</div>
      </div>
      <div class="logo-rayon">
        <img src="{{ asset('img/logo_pmii.png') }}" alt="Logo PMII Teknik">
      </div>
    </div>


    <div class="content">
      <div class="title">JUDUL</div>

      <div class="body-text">
        <!-- Isi surat Anda di sini -->

      </div>
    </div>
    <div class="footer-motto">Dzikir, Fikir, Amal Sholeh</div>
  </div>
</body>

</html>
