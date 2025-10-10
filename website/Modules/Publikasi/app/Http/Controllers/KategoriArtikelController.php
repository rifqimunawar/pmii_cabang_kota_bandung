<?php

namespace Modules\Publikasi\Http\Controllers;

use App\Helpers\Fungsi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Publikasi\Http\Requests\KategoriArtikelRequest;
use Modules\Publikasi\Models\KategoriArtikel;
use RealRashid\SweetAlert\Facades\Alert;

class KategoriArtikelController extends Controller
{
  public function index()
  {
    Fungsi::hakAksesRead('/publikasi/kategori_artikel');
    $alert = 'Delete Data!';
    $text = "Are you sure you want to delete?";
    confirmDelete($alert, $text);

    $data = KategoriArtikel::latest()->get();
    $title = 'List Data Kategori Artikel';
    return view(
      'publikasi::kategori_artikel/index',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function create()
  {
    Fungsi::hakAksesCreateEdit('/publikasi/kategori_artikel');

    $title = "Tambah Data";
    return view(
      'publikasi::kategori_artikel/form',
      [
        'title' => $title,
      ]
    );
  }
  public function edit($uuid)
  {
    Fungsi::hakAksesCreateEdit('/publikasi/kategori_artikel');
    $title = "Update Data";
    $data = KategoriArtikel::where('uuid', $uuid)->firstOrFail();


    return view(
      'publikasi::kategori_artikel/form',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function store(KategoriArtikelRequest $request)
  {
    Fungsi::hakAksesStore('/publikasi/kategori_artikel');
    $data = $request->validated();

    if ($fileName = Fungsi::saveImage($request, 'img', 'nama_gambar')) {
      $data['img'] = $fileName;
    }

    if ($request->id) {
      $dataModel = KategoriArtikel::findOrFail($request->id);
      $data['updated_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Update', $dataModel, $data);
    } else {
      $data['created_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Tambah', new KategoriArtikel, $data);
    }
    Alert::success('Success', 'Data berhasil ' . (!empty($request->id) ? 'diupdate' : 'disimpan'));
    return redirect()->route('kategori_artikel.index');
  }
  public function destroy($id)
  {
    Fungsi::hakAksesDelete('/publikasi/kategori_artikel');
    $data = KategoriArtikel::findOrFail($id);
    $data->deleted_by = Auth::user()->username;
    $data->save();
    $data->delete();
    Fungsi::logModelActivity('Hapus', $data);

    Alert::success('Success', 'Data berhasil dihapus!!');
    return redirect()->route('kategori_artikel.index');
  }
}
