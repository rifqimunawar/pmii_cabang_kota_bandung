<?php

namespace Modules\Master\Http\Controllers;

use App\Helpers\Fungsi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Master\Http\Requests\StatusLembagaRequest;
use Modules\Master\Models\StatusLembaga;
use RealRashid\SweetAlert\Facades\Alert;

class StatusLembagaController extends Controller
{
  public function index()
  {
    Fungsi::hakAksesRead('/master/status_lembaga');
    $alert = 'Delete Data!';
    $text = "Are you sure you want to delete?";
    confirmDelete($alert, $text);

    $data = StatusLembaga::latest()->get();
    $title = 'List Data Status Lembaga';
    return view(
      'master::status_lembaga/index',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function create()
  {
    Fungsi::hakAksesCreateEdit('/master/status_lembaga');

    $title = "Tambah Data";
    return view(
      'master::status_lembaga/form',
      [
        'title' => $title,
      ]
    );
  }
  public function edit($uuid)
  {
    Fungsi::hakAksesCreateEdit('/master/status_lembaga');
    $title = "Update Data";
    $data = StatusLembaga::where('uuid', $uuid)->firstOrFail();


    return view(
      'master::status_lembaga/form',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function store(StatusLembagaRequest $request)
  {
    Fungsi::hakAksesStore('/master/status_lembaga');
    $data = $request->validated();

    if ($fileName = Fungsi::saveImage($request, 'img', 'nama_gambar')) {
      $data['img'] = $fileName;
    }

    if ($request->id) {
      $dataModel = StatusLembaga::findOrFail($request->id);
      $data['updated_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Update', $dataModel, $data);
    } else {
      $data['created_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Tambah', new StatusLembaga, $data);
    }
    Alert::success('Success', 'Data berhasil ' . (!empty($request->id) ? 'diupdate' : 'disimpan'));
    return redirect()->route('status_lembaga.index');
  }
  public function destroy($id)
  {
    Fungsi::hakAksesDelete('/master/status_lembaga');
    $data = StatusLembaga::findOrFail($id);
    $data->deleted_by = Auth::user()->username;
    $data->save();
    $data->delete();
    Fungsi::logModelActivity('Hapus', $data);

    Alert::success('Success', 'Data berhasil dihapus!!');
    return redirect()->route('status_lembaga.index');
  }
}
