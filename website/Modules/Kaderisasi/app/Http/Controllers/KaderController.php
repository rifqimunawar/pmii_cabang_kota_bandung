<?php

namespace Modules\Kaderisasi\Http\Controllers;

use App\Helpers\Fungsi;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Kaderisasi\Http\Requests\ImportKaderRequest;
use Modules\Kaderisasi\Http\Requests\KaderRequest;
use Modules\Kaderisasi\Models\Kader;
use Modules\Master\Models\Komisariat;
use Modules\Master\Models\LevelKaderisasi;
use Modules\Master\Models\Rayon;
use Modules\Master\Models\Tahun;
use Mpdf\Mpdf;
use RealRashid\SweetAlert\Facades\Alert;

class KaderController extends Controller
{
  public function index(Request $request)
  {
    Fungsi::hakAksesRead('/kaderisasi/kader');
    confirmDelete('Delete Data!', 'Are you sure you want to delete?');

    $dataKomisariat = Komisariat::latest()->get();
    $dataRayon = Rayon::latest()->get();
    $dataLevelKaderisasi = LevelKaderisasi::latest()->get();
    $dataTahun = Tahun::latest()->get();

    $query = Kader::with(['kaderisasi', 'komisariat'])->latest();


    if ($request->filled('komisariat_id')) {
      $query->where('komisariat_id', $request->komisariat_id);
    }
    if ($request->filled('rayon_id')) {
      $query->where('rayon_id', $request->rayon_id);
    }
    if ($request->filled('level_kaderisasi_id')) {
      $query->where('level_kaderisasi_id', $request->level_kaderisasi_id);
    }
    if ($request->filled('tahun')) {
      $query->where('tahun', $request->tahun);
    }
    if ($request->filled('jk')) {
      $query->where('jk', $request->jk);
    }

    $data = $query->get();

    return view('kaderisasi::kader.index', [
      'title' => 'List Data Kader',
      'data' => $data,
      'dataKomisariat' => $dataKomisariat,
      'dataRayon' => $dataRayon,
      'dataLevelKaderisasi' => $dataLevelKaderisasi,
      'dataTahun' => $dataTahun,
    ]);
  }
  public function create()
  {
    Fungsi::hakAksesCreateEdit('/kaderisasi/kader');

    $dataKomisariat = Komisariat::latest()->get();
    $dataRayon = Rayon::latest()->get();
    $dataLevelKaderisasi = LevelKaderisasi::latest()->get();
    $dataTahun = Tahun::latest()->get();

    $title = "Tambah Data";
    return view(
      'kaderisasi::kader/form',
      [
        'title' => $title,
        'dataKomisariat' => $dataKomisariat,
        'dataRayon' => $dataRayon,
        'dataLevelKaderisasi' => $dataLevelKaderisasi,
        'dataTahun' => $dataTahun,
      ]
    );
  }
  public function edit($uuid)
  {
    Fungsi::hakAksesCreateEdit('/kaderisasi/kader');
    $title = "Update Data";
    $data = Kader::where('uuid', $uuid)->firstOrFail();
    $dataKomisariat = Komisariat::latest()->get();
    $dataRayon = Rayon::latest()->get();
    $dataLevelKaderisasi = LevelKaderisasi::latest()->get();
    $dataTahun = Tahun::latest()->get();

    return view(
      'kaderisasi::kader/form',
      [
        'title' => $title,
        'data' => $data,
        'dataKomisariat' => $dataKomisariat,
        'dataRayon' => $dataRayon,
        'dataLevelKaderisasi' => $dataLevelKaderisasi,
        'dataTahun' => $dataTahun,
      ]
    );
  }
  public function store(KaderRequest $request)
  {
    Fungsi::hakAksesStore('/kaderisasi/kader');
    $data = $request->validated();

    if ($fileName = Fungsi::saveImage($request, 'img', 'nama_gambar')) {
      $data['img'] = $fileName;
    }

    $fullname = $data['fullname'];
    $nim = $data['nim_nik'];
    $email = $this->generateEmail($fullname, $nim);

    if ($request->id) {
      $dataModel = Kader::findOrFail($request->id);
      $data['updated_by'] = Auth::user()->username;
      $dataModel->update($data);
      Fungsi::logModelActivity('Update', $dataModel, $data);
    } else {
      $dataUser = User::create([
        'name' => $data['fullname'],
        'email' => $data['email'] ?? $email,
        'username' => $data['nim_nik'],
        'password' => Hash::make($data['nim_nik']),
        'role_id' => 2,
      ]);

      $data['user_id'] = $dataUser->id;
      $data['created_by'] = Auth::user()->username;

      Fungsi::logModelActivity('Tambah', new Kader, $data);
    }

    Alert::success('Success', 'Data berhasil ' . (!empty($request->id) ? 'diupdate' : 'disimpan'));
    return redirect()->route('kader.index');
  }
  public function destroy($id)
  {
    Fungsi::hakAksesDelete('/kaderisasi/kader');
    $data = Kader::findOrFail($id);
    $data->deleted_by = Auth::user()->username;
    $data->save();
    $data->delete();
    Fungsi::logModelActivity('Hapus', $data);

    Alert::success('Success', 'Data berhasil dihapus!!');
    return redirect()->route('kader.index');
  }
  // ======================================================================= IMPORT EXCEL

  public function importExcel()
  {
    Fungsi::hakAksesCreateEdit('/kaderisasi/kader');

    $dataKomisariat = Komisariat::latest()->get();
    $dataRayon = Rayon::latest()->get();
    $dataLevelKaderisasi = LevelKaderisasi::latest()->get();
    $dataTahun = Tahun::latest()->get();

    $title = "Import Excel";
    return view(
      'kaderisasi::kader/import',
      [
        'title' => $title,
        'dataKomisariat' => $dataKomisariat,
        'dataRayon' => $dataRayon,
        'dataLevelKaderisasi' => $dataLevelKaderisasi,
        'dataTahun' => $dataTahun,
      ]
    );
  }
  public function importExcelStore(Request $request)
  {
    // Validasi file Excel
    $request->validate(
      [
        'excel' => 'required|mimes:xlsx,xls',
      ],
      [
        'excel.required' => 'File Excel wajib diunggah.',
        'excel.mimes' => 'File harus berupa Excel dengan format .xlsx atau .xls.',
      ]
    );

    try {
      // Baca file Excel
      $data = Excel::toArray([], $request->file('excel'))[0] ?? [];

      if (count($data) < 2) {
        return back()->with('error', 'File Excel kosong atau tidak memiliki header.');
      }

      $header = array_map('strtolower', $data[0]);
      unset($data[0]);

      $countSuccess = 0;
      $countFail = 0;
      $errorList = [];

      foreach ($data as $index => $row) {
        $rowData = array_combine($header, $row);

        if (!empty($rowData['tgl_lahir'])) {
          $rowData['tgl_lahir'] = $this->normalizeDate($rowData['tgl_lahir']);
        }

        // Validasi berdasarkan ImportKaderRequest
        $validator = Validator::make(
          $rowData,
          (new ImportKaderRequest)->rules(),
          (new ImportKaderRequest)->messages()
        );

        // Tambahan pengecekan manual
        $customErrors = [];

        if (!empty($rowData['nim_nik']) && Kader::where('nim_nik', $rowData['nim_nik'])->exists()) {
          $customErrors[] = "NIM/NIK '{$rowData['nim_nik']}' sudah terdaftar di sistem.";
        }

        if (!empty($rowData['email']) && User::where('email', $rowData['email'])->exists()) {
          $customErrors[] = "Email '{$rowData['email']}' sudah terdaftar di sistem.";
        }

        // Gabungkan semua error
        $allErrors = array_merge($validator->errors()->all(), $customErrors);

        // Jika ada error validasi
        if (!empty($allErrors)) {
          $countFail++;
          $errorList[] = [
            'row' => $index + 1,
            'nama_lengkap' => $rowData['nama_lengkap'] ?? '-',
            'errors' => $allErrors,
          ];
          continue;
        }

        try {
          $email = (isset($rowData['email']) && strlen(trim($rowData['email'])) >= 4)
            ? trim($rowData['email'])
            : $this->generateEmail($rowData['nama_lengkap'], $rowData['nim_nik']);


          // Buat user baru
          $user = User::create([
            'name' => $rowData['nama_lengkap'],
            'email' => $email,
            'username' => $rowData['nim_nik'],
            'password' => Hash::make($rowData['nim_nik']),
            'role_id' => 2, // default anggota
            'created_by' => Auth::user()->username,
          ]);

          // Simpan data kader
          $dataKader = [
            'komisariat_id' => $request->komisariat_id,
            'rayon_id' => $request->rayon_id,
            'fullname' => $rowData['nama_lengkap'],
            'nim_nik' => $rowData['nim_nik'],
            'jk' => $rowData['jk'] ?? null,
            'tempat_lahir' => $rowData['tempat_lahir'] ?? null,
            'tgl_lahir' => $rowData['tgl_lahir'] ?? null,
            'alamat' => $rowData['alamat'] ?? null,
            'alamat_domisili' => $rowData['alamat_domisili'] ?? null,
            'sma' => $rowData['sma'] ?? null,
            'thn_lulus_sma' => $rowData['thn_lulus_sma'] ?? null,
            'thn_masuk' => $rowData['thn_kuliah'] ?? null,
            'level_kaderisasi_id' => 3,
            'prodi' => $rowData['prodi'] ?? null,
            'no_telp' => $rowData['no_telp'] ?? null,
            'thn_mapaba' => $request->thn_mapaba,
            'user_id' => $user->id,
            'created_by' => Auth::user()->username,
          ];

          $kader = Kader::create($dataKader);

          Fungsi::logModelActivity('Import', $kader, $dataKader);

          $countSuccess++;
        } catch (\Throwable $th) {
          $countFail++;
          $errorList[] = [
            'row' => $index + 1,
            'nama_lengkap' => $rowData['nama_lengkap'] ?? '-',
            'errors' => ['Kesalahan sistem: ' . $th->getMessage()],
          ];
        }
      }

      // Jika ada error
      if ($countFail > 0) {
        $formattedErrors = "Beberapa data gagal diimport:\n\n";

        foreach ($errorList as $i => $err) {
          $formattedErrors .= "Baris " . ($i + 1) . " ({$err['nama_lengkap']}):\n";
          foreach ($err['errors'] as $e) {
            $formattedErrors .= "- {$e}\n";
          }
          $formattedErrors .= "\n";
        }


        return back()->with([
          'success' => "Import selesai. Berhasil: $countSuccess | Gagal: $countFail",
          'errorList' => $errorList,
        ]);

      }

      Alert::success('Berhasil', 'Semua data kader berhasil diimport.');
      return redirect()->route('kader.index');
    } catch (\Throwable $th) {
      return back()->with('error', 'Kesalahan sistem: ' . $th->getMessage());
    }
  }
  // ======================================================================= EXPORT EXCEL
  public function pdf(Request $request)
  {
    $build = $this->buildFilteredQueryAndTitles($request);

    $data = $build['query']->get();
    $title = $build['title'];
    $titleSm = $build['titleSm'];

    $html = view('kaderisasi::kader.export', [
      'title' => $title,
      'titleSm' => $titleSm,
      'data' => $data,
    ])->render();

    $mpdf = new Mpdf([
      'orientation' => 'L',
      'tempDir' => storage_path('app/mpdf-temp'),
      'margin_left' => 10,
      'margin_right' => 10,
      'margin_top' => 15,
      'margin_bottom' => 15,
      'margin_header' => 5,
      'margin_footer' => 5,
    ]);

    $mpdf->WriteHTML($html);

    $fileName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $title . '_' . now()->format('Ymd_His')) . '.pdf';

    return response($mpdf->Output($fileName, 'S'))
      ->header('Content-Type', 'application/pdf')
      ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
  }
  public function export(Request $request)
  {
    $build = $this->buildFilteredQueryAndTitles($request);

    $data = $build['query']->get();
    $title = $build['title'];
    $titleSm = $build['titleSm'];

    $content = view('kaderisasi::kader.export', [
      'title' => $title,
      'titleSm' => $titleSm,
      'data' => $data,
    ])->render();

    $fileName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $title . '_' . now()->format('Ymd_His')) . '.xls';

    return response($content)
      ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
      ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"')
      ->header('Cache-Control', 'max-age=0');
  }
  public function print(Request $request)
  {
    $build = $this->buildFilteredQueryAndTitles($request);

    $data = $build['query']->get();
    $title = $build['title'];
    $titleSm = $build['titleSm'];

    return view('kaderisasi::kader.export', [
      'title' => $title,
      'titleSm' => $titleSm,
      'data' => $data,
    ]);
  }
  // ======================================================================= HELPERS
  private function generateEmail($fullname, $nim_nik)
  {
    $baseEmail = strtolower(str_replace(' ', '', $fullname)) . strtolower(str_replace(' ', '', $nim_nik));
    $email = $baseEmail . '@pmii.com';

    $counter = 1;
    while (User::where('email', $email)->exists()) {
      $email = "{$baseEmail}{$counter}@pmii.com";
      $counter++;
    }

    return $email;
  }
  private function buildFilteredQueryAndTitles(Request $request)
  {
    $query = Kader::with(['kaderisasi', 'komisariat', 'user'])->latest();
    $title = "Database Kader PMII";
    $filterList = [];

    if ($request->filled('komisariat_id')) {
      $query->where('komisariat_id', $request->komisariat_id);
      $komisariat = Komisariat::find($request->komisariat_id)?->nama_komisariat ?? '';
      $filterList[] = "Komisariat: $komisariat";
      $title .= " Komisariat $komisariat";
    }

    if ($request->filled('rayon_id')) {
      $query->where('rayon_id', $request->rayon_id);
      $rayon = Rayon::find($request->rayon_id)?->nama_rayon ?? '';
      $filterList[] = "Rayon: $rayon";
      $title .= " Rayon $rayon";
    }

    if ($request->filled('level_kaderisasi_id')) {
      $query->where('level_kaderisasi_id', $request->level_kaderisasi_id);
      $level = LevelKaderisasi::find($request->level_kaderisasi_id)?->level_kaderisasi ?? '';
      $filterList[] = "Kaderisasi: $level";
    }

    if ($request->filled('tahun')) {
      $query->where('tahun', $request->tahun);
      $filterList[] = "Tahun: {$request->tahun}";
    }

    if ($request->filled('jk')) {
      $query->where('jk', $request->jk);
      $jkLabel = $request->jk === 'L' ? 'Laki-laki' : 'Perempuan';
      $filterList[] = "Jenis Kelamin: $jkLabel";
    }

    $titleSm = count($filterList) > 0
      ? implode(' | ', $filterList)
      : 'Semua data kader tanpa filter';

    $titleSm .= ' — Dicetak oleh ' . Auth::user()->username . ', ' . now()->format('d-m-Y H:i');

    return [
      'query' => $query,
      'title' => $title,
      'titleSm' => $titleSm,
    ];
  }
  private function normalizeDate($value)
  {
    try {
      // Jika berupa angka (serial Excel)
      if (is_numeric($value)) {
        return \Carbon\Carbon::instance(
          \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)
        )->format('Y-m-d');
      }

      // Bersihkan karakter yang aneh seperti koma, titik, spasi ganda
      $clean = trim(str_replace(['.', ',', ';'], [' ', ' ', ' '], $value));
      $clean = preg_replace('/\s+/', ' ', $clean); // hapus spasi berlebih

      // Ubah bulan dalam bahasa Indonesia → ke angka
      $bulanMap = [
        'januari' => '01',
        'februari' => '02',
        'maret' => '03',
        'april' => '04',
        'mei' => '05',
        'juni' => '06',
        'juli' => '07',
        'agustus' => '08',
        'september' => '09',
        'oktober' => '10',
        'november' => '11',
        'desember' => '12',
      ];
      foreach ($bulanMap as $indo => $num) {
        $clean = preg_replace("/\b$indo\b/i", $num, strtolower($clean));
      }

      // Sekarang coba ubah ke berbagai format umum
      $formats = [
        'Y-m-d',
        'Y/m/d',
        'Y.m.d',
        'd-m-Y',
        'd/m/Y',
        'd.m.Y',
        'm-d-Y',
        'm/d/Y',
        'm.d.Y',
        'd M Y',
        'd F Y',
        'j F Y',
        'j M Y',
        'd m Y',
        'j m Y',
        'd-m-y',
        'd/m/y',
        'Y-m',
        'Y/m',
        'd m',
        'd-m',
        'd/m',
      ];

      foreach ($formats as $format) {
        try {
          $parsed = \Carbon\Carbon::createFromFormat($format, $clean);
          if ($parsed) {
            // Jika user tidak isi tahun (contoh "17 Agustus"), tambahkan tahun sekarang
            if (strlen($clean) <= 5) {
              $parsed->year = date('Y');
            }
            return $parsed->format('Y-m-d');
          }
        } catch (\Exception $e) {
          continue;
        }
      }

      // Fallback ke parser fleksibel (strtoupper karena strtotime suka error di huruf kecil)
      $timestamp = strtotime(ucwords($clean));
      if ($timestamp) {
        return date('Y-m-d', $timestamp);
      }

      return null;
    } catch (\Exception $e) {
      return null;
    }
  }
  public function get_rayon_by_komi($id)
  {
    $data = Rayon::where('komisariat_id', $id)->get();
    return response()->json($data);
  }
}
