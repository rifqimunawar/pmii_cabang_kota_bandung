<!DOCTYPE html>
<html lang="en">
@php
  use App\Helpers\Fungsi;
  use app\Helpers\GetSettings;
@endphp

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>{{ $title }}</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 5%;
      padding: 0;
    }

    h3 {
      text-align: center;
      margin-top: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 1rem;
    }

    table,
    th,
    td {
      border: 1px solid #000;
    }

    th,
    td {
      padding: 8px;
      text-align: left;
    }

    th {
      background-color: #f2f2f2;
    }
  </style>
</head>

<body>
  <div style="text-align:center;">
    <h3>{{ $title }}</h3>
    <h5>{{ $titleSm }}</h5>
  </div>


  <!-- ISI KONTEN -->
  <table>
    <thead>
      <tr>
        <th class="text-nowarp">No</th>
        <th class="text-nowarp">Nama Lengkap</th>
        <th class="text-nowarp">Komisariat</th>
        <th class="text-nowarp">Rayon</th>
        <th class="text-nowarp">Kaderisasi</th>
        <th class="text-nowarp">NIM/NIK</th>
        <th class="text-nowarp">Jk</th>
        <th class="text-nowarp">Tempat Lahir</th>
        <th class="text-nowarp">Tgl Lahir</th>
        <th class="text-nowarp">Usia</th>
        <th class="text-nowarp">Alamat</th>
        <th class="text-nowarp">Alamat Domisili</th>
        <th class="text-nowarp">SMA/SMK/Sederajat</th>
        <th class="text-nowarp">Thn Lulus</th>
        <th class="text-nowarp">Thn Kuliah</th>
        <th class="text-nowarp">Thn Mapaba</th>
        <th class="text-nowarp">Prodi</th>
        <th class="text-nowarp">Username</th>
        <th class="text-nowarp">Email</th>
        <th class="text-nowarp">No Telp</th>

      </tr>
    </thead>
    <tbody>
      @php
        $total_kader = 0;
      @endphp
      @foreach ($data as $item)
        @php
          $total_kader += $item->index + 1 ?? 0;
        @endphp
        <tr class="odd gradeX">
          <td width="1%" class="fw-bold">{{ $loop->iteration }}</td>
          <td>{{ $item->fullname ?? '-' }}</td>
          <td>{{ $item->komisariat->nama_komisariat ?? '-' }}</td>
          <td>{{ $item->rayon->nama_rayon ?? '-' }}</td>
          <td>{{ $item->kaderisasi->level_kaderisasi ?? '-' }}</td>
          <td>{{ $item->nim_nik ?? '-' }}</td>
          <td>{{ $item->jk ?? '-' }}</td>
          <td>{{ $item->tempat_lahir ?? '-' }}</td>
          <td>{{ $item->tgl_lahir ?? '-' }}</td>
          <td>{{ Fungsi::usia($item->tgl_lahir ?? '') }}</td>
          <td>{{ $item->alamat ?? '-' }}</td>
          <td>{{ $item->alamat_domisili ?? '-' }}</td>
          <td>{{ $item->sma ?? '-' }}</td>
          <td>{{ $item->thn_lulus_sma ?? '-' }}</td>
          <td>{{ $item->thn_masuk ?? '-' }}</td>
          <td>{{ $item->thn_mapaba ?? '-' }}</td>
          <td>{{ $item->prodi ?? '-' }}</td>
          <td>{{ $item->user->username ?? '-' }}</td>
          <td>{{ $item->user->email ?? '-' }}</td>
          <td>{{ $item->no_telp ?? '-' }}</td>
        </tr>
      @endforeach
    </tbody>
    <tfoot>
      <tr>
        <th colspan="19" style="text-align: center">Total</th>
        <th>{{ $total_kader }}</th>
      </tr>
    </tfoot>
  </table>

  <script>
    window.onload = () => {
      window.print();
      setTimeout(() => window.close(), 500);
    };
  </script>
</body>

</html>
