<?php

namespace Modules\Master\Http\Controllers;

use App\Helpers\Fungsi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Master\Http\Requests\TahunRequest;
use Modules\Master\Models\Tahun;
use RealRashid\SweetAlert\Facades\Alert;

class TahunController extends Controller
{
  public function index()
  {
    Fungsi::hakAksesRead('/master/tahun');
    $alert = 'Delete Data!';
    $text = "Are you sure you want to delete?";
    confirmDelete($alert, $text);

    $data = Tahun::latest()->get();
    $title = 'List Data Tahun';
    return view(
      'master::tahun/index',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function create()
  {
    Fungsi::hakAksesCreateEdit('/master/tahun');

    $title = "Tambah Data";
    return view(
      'master::tahun/form',
      [
        'title' => $title,
      ]
    );
  }
  public function edit($uuid)
  {
    Fungsi::hakAksesCreateEdit('/master/tahun');
    $title = "Update Data";
    $data = Tahun::where('uuid', $uuid)->firstOrFail();


    return view(
      'master::tahun/form',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function store(TahunRequest $request)
  {
    Fungsi::hakAksesStore('/master/tahun');
    $data = $request->validated();

    if ($fileName = Fungsi::saveImage($request, 'img', 'nama_gambar')) {
      $data['img'] = $fileName;
    }

    if ($request->id) {
      $dataModel = Tahun::findOrFail($request->id);
      $data['updated_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Update', $dataModel, $data);
    } else {
      $data['created_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Tambah', new Tahun, $data);
    }
    Alert::success('Success', 'Data berhasil ' . (!empty($request->id) ? 'diupdate' : 'disimpan'));
    return redirect()->route('tahun.index');
  }
  public function destroy($id)
  {
    Fungsi::hakAksesDelete('/master/tahun');
    $data = Tahun::findOrFail($id);
    $data->deleted_by = Auth::user()->username;
    $data->save();
    $data->delete();
    Fungsi::logModelActivity('Hapus', $data);

    Alert::success('Success', 'Data berhasil dihapus!!');
    return redirect()->route('tahun.index');
  }
}
