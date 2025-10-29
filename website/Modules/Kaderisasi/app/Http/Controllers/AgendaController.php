<?php
namespace Modules\Kaderisasi\Http\Controllers;

use App\Helpers\Fungsi;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Kaderisasi\Http\Requests\AgendaRequest;
use Modules\Kaderisasi\Models\Agenda;
use Modules\Kaderisasi\Models\Kader;
use Modules\Master\Models\KategoriAgenda;
use Modules\Master\Models\Komisariat;
use Modules\Master\Models\Rayon;
use RealRashid\SweetAlert\Facades\Alert;

class AgendaController extends Controller
{
    public function index()
    {
        Fungsi::hakAksesRead('/kaderisasi/agenda');
        $alert = 'Delete Data!';
        $text  = "Are you sure you want to delete?";
        confirmDelete($alert, $text);

        $data  = Agenda::latest()->get();
        $title = 'List Data Anggota';
        return view(
            'kaderisasi::agenda/index',
            [
                'title' => $title,
                'data'  => $data,
            ]
        );
    }
    public function create()
    {
        Fungsi::hakAksesCreateEdit('/kaderisasi/agenda');

        $dataKomisariat = Komisariat::latest()->get();
        $dataRayon      = Rayon::with('komisariat')->latest()->get();
        $dataKader      = Kader::latest()->get();
        $kategoriAgenda = KategoriAgenda::latest()->get();
        $title          = "Tambah Data";
        return view(
            'kaderisasi::agenda/form',
            [
                'title'          => $title,
                'dataKomisariat' => $dataKomisariat,
                'dataRayon'      => $dataRayon,
                'dataKader'      => $dataKader,
                'kategoriAgenda' => $kategoriAgenda,
            ]
        );
    }
    public function edit($uuid)
    {
        Fungsi::hakAksesCreateEdit('/kaderisasi/agenda');
        $title          = "Update Data";
        $data           = Agenda::where('uuid', $uuid)->firstOrFail();
        $data->peserta  = json_decode($data->peserta, true);
        $dataKomisariat = Komisariat::latest()->get();
        $dataRayon      = Rayon::with('komisariat')->latest()->get();
        $dataKader      = Kader::latest()->get();
        $kategoriAgenda = KategoriAgenda::latest()->get();

        return view(
            'kaderisasi::agenda/form',
            [
                'title'          => $title,
                'data'           => $data,
                'dataKomisariat' => $dataKomisariat,
                'dataRayon'      => $dataRayon,
                'dataKader'      => $dataKader,
                'kategoriAgenda' => $kategoriAgenda,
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
            $dataModel          = Agenda::findOrFail($request->id);
            $data['peserta']    = json_encode($request->input('peserta'));
            $data['updated_by'] = Auth::user()->username;
            Fungsi::logModelActivity('Update', $dataModel, $data);
        } else {
            $data['peserta']    = json_encode($request->input('peserta'));
            $data['created_by'] = Auth::user()->username;
            Fungsi::logModelActivity('Tambah', new Agenda, $data);
        }
        Alert::success('Success', 'Data berhasil ' . (! empty($request->id) ? 'diupdate' : 'disimpan'));
        return redirect()->route('agenda.index');
    }
    public function destroy($id)
    {
        Fungsi::hakAksesDelete('/kaderisasi/agenda');
        $data             = Agenda::findOrFail($id);
        $data->deleted_by = Auth::user()->username;
        $data->save();
        $data->delete();
        Fungsi::logModelActivity('Hapus', $data);

        Alert::success('Success', 'Data berhasil dihapus!!');
        return redirect()->route('agenda.index');
    }

    // ====================================
    public function update($uuid)
    {
        Fungsi::hakAksesCreateEdit('/kaderisasi/agenda');
        $title          = "Update Data";
        $data           = Agenda::where('uuid', $uuid)->firstOrFail();
        $data->peserta  = json_decode($data->peserta, true);
        $dataKomisariat = Komisariat::latest()->get();
        $dataRayon      = Rayon::with('komisariat')->latest()->get();
        $dataKader      = Kader::latest()->get();
        $kategoriAgenda = KategoriAgenda::latest()->get();

        return view(
            'kaderisasi::agenda/update',
            [
                'title'          => $title,
                'data'           => $data,
                'dataKomisariat' => $dataKomisariat,
                'dataRayon'      => $dataRayon,
                'dataKader'      => $dataKader,
                'kategoriAgenda' => $kategoriAgenda,
            ]
        );
    }
    public function laporan($uuid)
    {
        Fungsi::hakAksesCreateEdit('/kaderisasi/agenda');
        $title          = "Update Data";
        $data           = Agenda::where('uuid', $uuid)->firstOrFail();
        $data->peserta  = json_decode($data->peserta, true);
        $dataKomisariat = Komisariat::latest()->get();
        $dataRayon      = Rayon::with('komisariat')->latest()->get();
        $dataKader      = Kader::latest()->get();
        $kategoriAgenda = KategoriAgenda::latest()->get();

        return view(
            'kaderisasi::agenda/laporan',
            [
                'title'          => $title,
                'data'           => $data,
                'dataKomisariat' => $dataKomisariat,
                'dataRayon'      => $dataRayon,
                'dataKader'      => $dataKader,
                'kategoriAgenda' => $kategoriAgenda,
            ]
        );
    }

    public function show($uuid)
    {
        Fungsi::hakAksesCreateEdit('/kaderisasi/agenda');
        $title = "Detail Agenda";
        $data  = Agenda::where('uuid', $uuid)->firstOrFail();
        // get data peserta agenda
        $agenda      = Agenda::where('uuid', $uuid)->first();
        $pesertaIds  = json_decode($agenda->peserta, true);
        $dataPeserta = Kader::whereIn('id', $pesertaIds)->get();

        // $data->peserta = json_decode($data->peserta, true);
        $dataKomisariat = Komisariat::latest()->get();
        $dataRayon      = Rayon::with('komisariat')->latest()->get();
        $dataKader      = Kader::latest()->get();
        $kategoriAgenda = KategoriAgenda::latest()->get();

        return view(
            'kaderisasi::agenda/show',
            [
                'title'          => $title,
                'data'           => $data,
                'dataKomisariat' => $dataKomisariat,
                'dataRayon'      => $dataRayon,
                'dataKader'      => $dataKader,
                'dataPeserta'    => $dataPeserta,
                'kategoriAgenda' => $kategoriAgenda,
            ]
        );
    }
}
