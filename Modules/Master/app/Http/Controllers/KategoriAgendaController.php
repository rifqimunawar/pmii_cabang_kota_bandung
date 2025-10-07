<?php

namespace Modules\Master\Http\Controllers;

use App\Helpers\Fungsi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Master\Http\Requests\KategoriAgendaRequest;
use Modules\Master\Models\KategoriAgenda;
use RealRashid\SweetAlert\Facades\Alert;

class KategoriAgendaController extends Controller
{
  public function index()
  {
    Fungsi::hakAksesRead('/master/kategori');
    $alert = 'Delete Data!';
    $text = "Are you sure you want to delete?";
    confirmDelete($alert, $text);

    $data = KategoriAgenda::latest()->get();
    $title = 'List Data Kategori Agenda';
    return view(
      'master::kategori_agenda/index',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function create()
  {
    Fungsi::hakAksesCreateEdit('/master/kategori');

    $title = "Tambah Data";
    return view(
      'master::kategori_agenda/form',
      [
        'title' => $title,
      ]
    );
  }
  public function edit($uuid)
  {
    Fungsi::hakAksesCreateEdit('/master/kategori');
    $title = "Update Data";
    $data = KategoriAgenda::where('uuid', $uuid)->firstOrFail();


    return view(
      'master::kategori_agenda/form',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function store(KategoriAgendaRequest $request)
  {
    Fungsi::hakAksesStore('/master/kategori');
    $data = $request->validated();

    if ($fileName = Fungsi::saveImage($request, 'img', 'nama_gambar')) {
      $data['img'] = $fileName;
    }

    if ($request->id) {
      $dataModel = KategoriAgenda::findOrFail($request->id);
      $data['updated_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Update', $dataModel, $data);
    } else {
      $data['created_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Tambah', new KategoriAgenda, $data);
    }
    Alert::success('Success', 'Data berhasil ' . (!empty($request->id) ? 'diupdate' : 'disimpan'));
    return redirect()->route('kategori.index');
  }
  public function destroy($id)
  {
    Fungsi::hakAksesDelete('/master/kategori');
    $data = KategoriAgenda::findOrFail($id);
    $data->deleted_by = Auth::user()->username;
    $data->save();
    $data->delete();
    Fungsi::logModelActivity('Hapus', $data);

    Alert::success('Success', 'Data berhasil dihapus!!');
    return redirect()->route('kategori.index');
  }
}
