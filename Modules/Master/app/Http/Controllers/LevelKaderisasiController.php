<?php

namespace Modules\Master\Http\Controllers;

use App\Helpers\Fungsi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Master\Http\Requests\LevelKaderisasiRequest;
use Modules\Master\Models\LevelKaderisasi;
use RealRashid\SweetAlert\Facades\Alert;

class LevelKaderisasiController extends Controller
{
  public function index()
  {
    Fungsi::hakAksesRead('/master/level-kaderisasi');
    $alert = 'Delete Data!';
    $text = "Are you sure you want to delete?";
    confirmDelete($alert, $text);

    $data = LevelKaderisasi::latest()->get();
    $title = 'List Data Level Kaderisasi';
    return view(
      'master::level_kaderisasi/index',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function create()
  {
    Fungsi::hakAksesCreateEdit('/master/level-kaderisasi');

    $title = "Tambah Data";
    return view(
      'master::level_kaderisasi/form',
      [
        'title' => $title,
      ]
    );
  }
  public function edit($uuid)
  {
    Fungsi::hakAksesCreateEdit('/master/level-kaderisasi');
    $title = "Update Data";
    $data = LevelKaderisasi::where('uuid', $uuid)->firstOrFail();


    return view(
      'master::level_kaderisasi/form',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function store(LevelKaderisasiRequest $request)
  {
    Fungsi::hakAksesStore('/master/level-kaderisasi');
    $data = $request->validated();

    if ($fileName = Fungsi::saveImage($request, 'img', 'nama_gambar')) {
      $data['img'] = $fileName;
    }
    if ($request->id) {
      $dataModel = LevelKaderisasi::findOrFail($request->id);
      $data['updated_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Update', $dataModel, $data);
    } else {
      $data['created_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Tambah', new LevelKaderisasi, $data);
    }
    Alert::success('Success', 'Data berhasil ' . (!empty($request->id) ? 'diupdate' : 'disimpan'));
    return redirect()->route('level_kaderisasi.index');
  }
  public function destroy($id)
  {
    Fungsi::hakAksesDelete('/master/level-kaderisasi');
    $data = LevelKaderisasi::findOrFail($id);
    $data->deleted_by = Auth::user()->username;
    $data->save();
    $data->delete();
    Fungsi::logModelActivity('Hapus', $data);

    Alert::success('Success', 'Data berhasil dihapus!!');
    return redirect()->route('level_kaderisasi.index');
  }
}
