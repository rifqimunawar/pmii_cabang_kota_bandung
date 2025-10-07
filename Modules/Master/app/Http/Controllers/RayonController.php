<?php

namespace Modules\Master\Http\Controllers;

use App\Helpers\Fungsi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Master\Http\Requests\RayonRequest;
use Modules\Master\Models\Komisariat;
use Modules\Master\Models\Rayon;
use Modules\Master\Models\StatusLembaga;
use RealRashid\SweetAlert\Facades\Alert;

class RayonController extends Controller
{
  public function index()
  {
    Fungsi::hakAksesRead('/master/rayon');
    $alert = 'Delete Data!';
    $text = "Are you sure you want to delete?";
    confirmDelete($alert, $text);

    $data = Rayon::with(['komisariat', 'statusLembaga'])->get();
    $title = 'List Data Rayon';

    // dd($data);
    return view(
      'master::rayon/index',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function create()
  {
    Fungsi::hakAksesCreateEdit('/master/rayon');

    $dataKomisariat = Komisariat::latest()->get();
    $dataStatusLembaga = StatusLembaga::latest()->get();

    $title = "Tambah Data";
    return view(
      'master::rayon/form',
      [
        'title' => $title,
        'dataKomisariat' => $dataKomisariat,
        'dataStatusLembaga' => $dataStatusLembaga,
      ]
    );
  }
  public function edit($uuid)
  {
    Fungsi::hakAksesCreateEdit('/master/rayon');
    $title = "Update Data";
    $data = Rayon::where('uuid', $uuid)->firstOrFail();
    $dataKomisariat = Komisariat::latest()->get();
    $dataStatusLembaga = StatusLembaga::latest()->get();

    return view(
      'master::rayon/form',
      [
        'title' => $title,
        'data' => $data,
        'dataKomisariat' => $dataKomisariat,
        'dataStatusLembaga' => $dataStatusLembaga,
      ]
    );
  }
  public function store(RayonRequest $request)
  {
    Fungsi::hakAksesStore('/master/rayon');
    $data = $request->validated();

    if ($fileName = Fungsi::saveImage($request, 'img', 'nama_gambar')) {
      $data['img'] = $fileName;
    }

    if ($request->id) {
      $dataModel = Rayon::findOrFail($request->id);
      $data['updated_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Update', $dataModel, $data);
    } else {
      $data['created_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Tambah', new Rayon, $data);
    }
    Alert::success('Success', 'Data berhasil ' . (!empty($request->id) ? 'diupdate' : 'disimpan'));
    return redirect()->route('rayon.index');
  }
  public function destroy($id)
  {
    Fungsi::hakAksesDelete('/master/rayon');
    $data = Rayon::findOrFail($id);
    $data->deleted_by = Auth::user()->username;
    $data->save();
    $data->delete();
    Fungsi::logModelActivity('Hapus', $data);

    Alert::success('Success', 'Data berhasil dihapus!!');
    return redirect()->route('rayon.index');
  }
}
