<?php

namespace Modules\Master\Http\Controllers;

use App\Helpers\Fungsi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Master\Http\Requests\KomisariatRequest;
use Modules\Master\Models\Komisariat;
use Modules\Master\Models\StatusLembaga;
use RealRashid\SweetAlert\Facades\Alert;

class KomisariatController extends Controller
{
  public function index()
  {
    Fungsi::hakAksesRead('/master/komisariat');
    $alert = 'Delete Data!';
    $text = "Are you sure you want to delete?";
    confirmDelete($alert, $text);

    $data = Komisariat::latest()->get();
    $title = 'List Data Komisariat';
    return view(
      'master::komisariat/index',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function create()
  {
    Fungsi::hakAksesCreateEdit('/master/komisariat');

    $dataStatusLembaga = StatusLembaga::latest()->get();
    $title = "Tambah Data";
    return view(
      'master::komisariat/form',
      [
        'title' => $title,
        'dataStatusLembaga' => $dataStatusLembaga,
      ]
    );
  }
  public function edit($uuid)
  {
    Fungsi::hakAksesCreateEdit('/master/komisariat');
    $title = "Update Data";
    $data = Komisariat::where('uuid', $uuid)->firstOrFail();
    $dataStatusLembaga = StatusLembaga::latest()->get();

    return view(
      'master::komisariat/form',
      [
        'title' => $title,
        'data' => $data,
        'dataStatusLembaga' => $dataStatusLembaga,
      ]
    );
  }
  public function store(KomisariatRequest $request)
  {
    Fungsi::hakAksesStore('/master/komisariat');
    $data = $request->validated();

    if ($fileName = Fungsi::saveImage($request, 'img', 'nama_gambar')) {
      $data['img'] = $fileName;
    }

    if ($request->id) {
      $dataModel = Komisariat::findOrFail($request->id);
      $data['updated_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Update', $dataModel, $data);
    } else {
      $data['created_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Tambah', new Komisariat, $data);
    }
    Alert::success('Success', 'Data berhasil ' . (!empty($request->id) ? 'diupdate' : 'disimpan'));
    return redirect()->route('komisariat.index');
  }
  public function destroy($id)
  {
    Fungsi::hakAksesDelete('/master/komisariat');
    $data = Komisariat::findOrFail($id);
    $data->deleted_by = Auth::user()->username;
    $data->save();
    $data->delete();
    Fungsi::logModelActivity('Hapus', $data);

    Alert::success('Success', 'Data berhasil dihapus!!');
    return redirect()->route('komisariat.index');
  }
}
