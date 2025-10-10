<?php

namespace Modules\Publikasi\Http\Controllers;

use App\Helpers\Fungsi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Publikasi\Http\Requests\KategoriEbookRequest;
use Modules\Publikasi\Models\KategoriEbook;
use RealRashid\SweetAlert\Facades\Alert;

class KategoriEbookController extends Controller
{
  public function index()
  {
    Fungsi::hakAksesRead('/publikasi/kategori_ebook');
    $alert = 'Delete Data!';
    $text = "Are you sure you want to delete?";
    confirmDelete($alert, $text);

    $data = KategoriEbook::latest()->get();
    $title = 'List Data Kategori Ebook';
    return view(
      'publikasi::kategori_ebook/index',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function create()
  {
    Fungsi::hakAksesCreateEdit('/publikasi/kategori_ebook');

    $title = "Tambah Data";
    return view(
      'publikasi::kategori_ebook/form',
      [
        'title' => $title,
      ]
    );
  }
  public function edit($uuid)
  {
    Fungsi::hakAksesCreateEdit('/publikasi/kategori_ebook');
    $title = "Update Data";
    $data = KategoriEbook::where('uuid', $uuid)->firstOrFail();


    return view(
      'publikasi::kategori_ebook/form',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function store(KategoriEbookRequest $request)
  {
    Fungsi::hakAksesStore('/publikasi/kategori_ebook');
    $data = $request->validated();

    if ($fileName = Fungsi::saveImage($request, 'img', 'nama_gambar')) {
      $data['img'] = $fileName;
    }

    if ($request->id) {
      $dataModel = KategoriEbook::findOrFail($request->id);
      $data['updated_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Update', $dataModel, $data);
    } else {
      $data['created_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Tambah', new KategoriEbook, $data);
    }
    Alert::success('Success', 'Data berhasil ' . (!empty($request->id) ? 'diupdate' : 'disimpan'));
    return redirect()->route('kategori_ebook.index');
  }
  public function destroy($id)
  {
    Fungsi::hakAksesDelete('/publikasi/kategori_ebook');
    $data = KategoriEbook::findOrFail($id);
    $data->deleted_by = Auth::user()->username;
    $data->save();
    $data->delete();
    Fungsi::logModelActivity('Hapus', $data);

    Alert::success('Success', 'Data berhasil dihapus!!');
    return redirect()->route('kategori_ebook.index');
  }
}
