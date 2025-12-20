<?php

namespace App\Http\Controllers; 

use App\Models\DataMember;
use App\Http\Requests\StoreDataMemberRequest;
use App\Http\Requests\UpdateDataMemberRequest;
use App\Exports\DataMemberExport;
use Maatwebsite\Excel\Facades\Excel;


class DataMemberController extends Controller
{
    public function index()
    {
        $member = DataMember::orderBy('id_member', 'desc')->get();
        return view('content.data-member.index',compact('member'));
    }

    public function create()
    {
        $kodeMember = $this->generateKodeMember();
        $tanggalDaftar = now()->toDateString(); // YYYY-MM-DD

        return view('content.data-member.create',[
        'kodeMember' => $kodeMember,
        'tanggalDaftar' => $tanggalDaftar,
    ]);
    }

    public function store(StoreDataMemberRequest $request)
    {
        DataMember::create($request->validated());

        return redirect()
            ->route('data-member.index')
            ->with('success', 'Member berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $member = DataMember::findOrFail($id);
        return view('content.data-member.edit', compact('member'));
    }

    public function update(UpdateDataMemberRequest $request, $id)
    {
        $member = DataMember::findOrFail($id);

        $member->update($request->validated());

        return redirect()
            ->route('data-member.index')
            ->with('success', 'Member berhasil diperbarui.');
    }

    public function destroy($id) 
    {
        $member = DataMember::findOrFail($id);
        $member->delete();

        return redirect()
            ->route('data-member.index')
            ->with('success', 'Member berhasil dihapus.');
    }

    public function export()
    {
        $fileName = 'data_member_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new DataMemberExport, $fileName);
    }

    private function generateKodeMember(): string
    {
        $last = DataMember::orderBy('id_member', 'desc')->first();

        if (!$last || !$last->kode_member) {
            return 'MBR-000001';
        }

        $lastNumber = (int) preg_replace('/\D/', '', $last->kode_member);
        $nextNumber = $lastNumber + 1;

        return 'MBR-' . str_pad((string) $nextNumber, 6, '0', STR_PAD_LEFT);
    }


} 
