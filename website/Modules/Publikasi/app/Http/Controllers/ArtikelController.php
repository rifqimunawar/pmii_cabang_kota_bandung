<?php

namespace Modules\Publikasi\Http\Controllers;

use App\Helpers\Fungsi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Publikasi\Http\Requests\ArtikelRequest;
use Modules\Publikasi\Models\Artikel;
use RealRashid\SweetAlert\Facades\Alert;

class ArtikelController extends Controller
{
  public function index()
  {
    Fungsi::hakAksesRead('/publikasi/artikel');
    $alert = 'Delete Data!';
    $text = "Are you sure you want to delete?";
    confirmDelete($alert, $text);

    $data = Artikel::latest()->get();
    $title = 'List Data Artikel';
    return view(
      'publikasi::artikel/index',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function create()
  {
    Fungsi::hakAksesCreateEdit('/publikasi/artikel');

    $title = "Tambah Data";
    return view(
      'publikasi::artikel/form',
      [
        'title' => $title,
      ]
    );
  }
  public function edit($uuid)
  {
    Fungsi::hakAksesCreateEdit('/publikasi/artikel');
    $title = "Update Data";
    $data = Artikel::where('uuid', $uuid)->firstOrFail();


    return view(
      'publikasi::artikel/form',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function store(ArtikelRequest $request)
  {
    Fungsi::hakAksesStore('/publikasi/artikel');
    $data = $request->validated();

    if ($fileName = Fungsi::saveImage($request, 'img', 'nama_gambar')) {
      $data['img'] = $fileName;
    }

    if ($request->id) {
      $dataModel = Artikel::findOrFail($request->id);
      $data['updated_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Update', $dataModel, $data);
    } else {
      $data['created_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Tambah', new Artikel, $data);
    }
    Alert::success('Success', 'Data berhasil ' . (!empty($request->id) ? 'diupdate' : 'disimpan'));
    return redirect()->route('artikel.index');
  }
  public function destroy($id)
  {
    Fungsi::hakAksesDelete('/publikasi/artikel');
    $data = Artikel::findOrFail($id);
    $data->deleted_by = Auth::user()->username;
    $data->save();
    $data->delete();
    Fungsi::logModelActivity('Hapus', $data);

    Alert::success('Success', 'Data berhasil dihapus!!');
    return redirect()->route('artikel.index');
  }
}
