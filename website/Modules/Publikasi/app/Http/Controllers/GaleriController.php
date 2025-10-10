<?php

namespace Modules\Publikasi\Http\Controllers;

use App\Helpers\Fungsi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Publikasi\Http\Requests\GaleriRequest;
use Modules\Publikasi\Models\Galeri;
use RealRashid\SweetAlert\Facades\Alert;

class GaleriController extends Controller
{
  public function index()
  {
    Fungsi::hakAksesRead('/publikasi/galeri');
    $alert = 'Delete Data!';
    $text = "Are you sure you want to delete?";
    confirmDelete($alert, $text);

    $data = Galeri::latest()->get();
    $title = 'List Data Galeri';
    return view(
      'publikasi::galeri/index',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function create()
  {
    Fungsi::hakAksesCreateEdit('/publikasi/galeri');

    $title = "Tambah Data";
    return view(
      'publikasi::galeri/form',
      [
        'title' => $title,
      ]
    );
  }
  public function edit($uuid)
  {
    Fungsi::hakAksesCreateEdit('/publikasi/galeri');
    $title = "Update Data";
    $data = Galeri::where('uuid', $uuid)->firstOrFail();


    return view(
      'publikasi::galeri/form',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function store(GaleriRequest $request)
  {
    Fungsi::hakAksesStore('/publikasi/galeri');
    $data = $request->validated();

    if ($fileName = Fungsi::saveImage($request, 'img', 'nama_gambar')) {
      $data['img'] = $fileName;
    }

    if ($request->id) {
      $dataModel = Galeri::findOrFail($request->id);
      $data['updated_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Update', $dataModel, $data);
    } else {
      $data['created_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Tambah', new Galeri, $data);
    }
    Alert::success('Success', 'Data berhasil ' . (!empty($request->id) ? 'diupdate' : 'disimpan'));
    return redirect()->route('galeri.index');
  }
  public function destroy($id)
  {
    Fungsi::hakAksesDelete('/publikasi/galeri');
    $data = Galeri::findOrFail($id);
    $data->deleted_by = Auth::user()->username;
    $data->save();
    $data->delete();
    Fungsi::logModelActivity('Hapus', $data);

    Alert::success('Success', 'Data berhasil dihapus!!');
    return redirect()->route('galeri.index');
  }
}
