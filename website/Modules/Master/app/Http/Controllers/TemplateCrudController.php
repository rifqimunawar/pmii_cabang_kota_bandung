<?php
namespace Modules\Master\Http\Controllers;

use App\Helpers\Fungsi;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Master\Http\Requests\TemplateCrudRequest;
use Modules\Master\Models\TemplateCrud;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class TemplateCrudController extends Controller
{
    public function index()
    {
        Fungsi::hakAksesRead('/master/template_crud');
        $alert = 'Delete Data!';
        $text  = "Are you sure you want to delete?";
        confirmDelete($alert, $text);

        $title = 'List Data Template CRUD';
        return view('master::template_crud.index', compact('title'));
    }

    public function data()
    {
        Fungsi::hakAksesRead('/master/template_crud');
        $query = TemplateCrud::select(['id', 'uuid', 'title']);

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('aksi', function ($row) {
                return Fungsi::tombolEdit('template_crud.edit', $row->uuid)
                . Fungsi::tombolDelete('template_crud.destroy', $row->id);
            })
            ->rawColumns(['aksi'])
            ->make(true);
    }

    public function create()
    {
        Fungsi::hakAksesCreateEdit('/master/template_crud');

        $title = "Tambah Data";
        return view(
            'master::template_crud/form',
            [
                'title' => $title,
            ]
        );
    }
    public function edit($uuid)
    {
        Fungsi::hakAksesCreateEdit('/master/template_crud');
        $title = "Update Data";
        $data  = TemplateCrud::where('uuid', $uuid)->firstOrFail();

        return view(
            'master::template_crud/form',
            [
                'title' => $title,
                'data'  => $data,
            ]
        );
    }
    public function store(TemplateCrudRequest $request)
    {
        Fungsi::hakAksesStore('/master/template_crud');
        $data = $request->validated();

        if ($fileName = Fungsi::saveImage($request, 'img', 'nama_gambar')) {
            $data['img'] = $fileName;
        }

        if ($request->id) {
            $dataModel          = TemplateCrud::findOrFail($request->id);
            $data['updated_by'] = Auth::user()->username;
            Fungsi::logModelActivity('Update', $dataModel, $data);
        } else {
            $data['created_by'] = Auth::user()->username;
            Fungsi::logModelActivity('Tambah', new TemplateCrud, $data);
        }
        Alert::success('Success', 'Data berhasil ' . (! empty($request->id) ? 'diupdate' : 'disimpan'));
        return redirect()->route('template_crud.index');
    }
    public function destroy($id)
    {
        Fungsi::hakAksesDelete('/master/template_crud');
        $data             = TemplateCrud::findOrFail($id);
        $data->deleted_by = Auth::user()->username;
        $data->save();
        $data->delete();
        Fungsi::logModelActivity('Hapus', $data);

        Alert::success('Success', 'Data berhasil dihapus!!');
        return redirect()->route('template_crud.index');
    }
}
