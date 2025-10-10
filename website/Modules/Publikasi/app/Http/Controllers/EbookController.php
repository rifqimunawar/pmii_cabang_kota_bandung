<?php

namespace Modules\Publikasi\Http\Controllers;

use App\Helpers\Fungsi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Publikasi\Http\Requests\EbookRequest;
use Modules\Publikasi\Models\Ebook;
use RealRashid\SweetAlert\Facades\Alert;

class EbookController extends Controller
{
  public function index()
  {
    Fungsi::hakAksesRead('/publikasi/ebook');
    $alert = 'Delete Data!';
    $text = "Are you sure you want to delete?";
    confirmDelete($alert, $text);

    $data = Ebook::latest()->get();
    $title = 'List Data Ebook';
    return view(
      'publikasi::ebook/index',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function create()
  {
    Fungsi::hakAksesCreateEdit('/publikasi/ebook');

    $title = "Tambah Data";
    return view(
      'publikasi::ebook/form',
      [
        'title' => $title,
      ]
    );
  }
  public function edit($uuid)
  {
    Fungsi::hakAksesCreateEdit('/publikasi/ebook');
    $title = "Update Data";
    $data = Ebook::where('uuid', $uuid)->firstOrFail();


    return view(
      'publikasi::ebook/form',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function store(EbookRequest $request)
  {
    Fungsi::hakAksesStore('/publikasi/ebook');
    $data = $request->validated();

    if ($fileName = Fungsi::saveImage($request, 'img', 'nama_gambar')) {
      $data['img'] = $fileName;
    }

    if ($request->id) {
      $dataModel = Ebook::findOrFail($request->id);
      $data['updated_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Update', $dataModel, $data);
    } else {
      $data['created_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Tambah', new Ebook, $data);
    }
    Alert::success('Success', 'Data berhasil ' . (!empty($request->id) ? 'diupdate' : 'disimpan'));
    return redirect()->route('ebook.index');
  }
  public function destroy($id)
  {
    Fungsi::hakAksesDelete('/publikasi/ebook');
    $data = Ebook::findOrFail($id);
    $data->deleted_by = Auth::user()->username;
    $data->save();
    $data->delete();
    Fungsi::logModelActivity('Hapus', $data);

    Alert::success('Success', 'Data berhasil dihapus!!');
    return redirect()->route('ebook.index');
  }
}
