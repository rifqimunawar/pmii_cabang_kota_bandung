<?php

namespace Modules\Kaderisasi\Http\Controllers;

use App\Helpers\Fungsi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Kaderisasi\Http\Requests\AgendaRequest;
use Modules\Kaderisasi\Models\Agenda;
use RealRashid\SweetAlert\Facades\Alert;

class AgendaController extends Controller
{
  public function index()
  {
    Fungsi::hakAksesRead('/kaderisasi/agenda');
    $alert = 'Delete Data!';
    $text = "Are you sure you want to delete?";
    confirmDelete($alert, $text);

    $data = Agenda::latest()->get();
    $title = 'List Data Anggota';
    return view(
      'kaderisasi::agenda/index',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function create()
  {
    Fungsi::hakAksesCreateEdit('/kaderisasi/agenda');

    $title = "Tambah Data";
    return view(
      'kaderisasi::agenda/form',
      [
        'title' => $title,
      ]
    );
  }
  public function edit($uuid)
  {
    Fungsi::hakAksesCreateEdit('/kaderisasi/agenda');
    $title = "Update Data";
    $data = Agenda::where('uuid', $uuid)->firstOrFail();


    return view(
      'kaderisasi::agenda/form',
      [
        'title' => $title,
        'data' => $data,
      ]
    );
  }
  public function store(AgendaRequest $request)
  {
    Fungsi::hakAksesStore('/kaderisasi/agenda');
    $data = $request->validated();

    if ($fileName = Fungsi::saveImage($request, 'img', 'nama_gambar')) {
      $data['img'] = $fileName;
    }

    if ($request->id) {
      $dataModel = Agenda::findOrFail($request->id);
      $data['updated_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Update', $dataModel, $data);
    } else {
      $data['created_by'] = Auth::user()->username;
      Fungsi::logModelActivity('Tambah', new Agenda, $data);
    }
    Alert::success('Success', 'Data berhasil ' . (!empty($request->id) ? 'diupdate' : 'disimpan'));
    return redirect()->route('agenda.index');
  }
  public function destroy($id)
  {
    Fungsi::hakAksesDelete('/kaderisasi/agenda');
    $data = Agenda::findOrFail($id);
    $data->deleted_by = Auth::user()->username;
    $data->save();
    $data->delete();
    Fungsi::logModelActivity('Hapus', $data);

    Alert::success('Success', 'Data berhasil dihapus!!');
    return redirect()->route('agenda.index');
  }
}
