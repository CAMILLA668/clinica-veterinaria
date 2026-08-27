<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Certificate;
use App\Http\Requests\CertificateRequest;
use App\Models\Animal;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    public function index(Request $request) {
        $search = $request->get('search');

        $certificates = Certificate::with(['animal.tutor'])
        ->when($search, function ($query) use ($search){
            $query->whereHas('animal', function ($q) use ($search){
                $q->where('name', 'like', "%{$search}%")
                ->orWhereHas('tutor', fn($t) => $t->where('name', 'like', "%{$search}%"));
            })->orWhere('title', 'like', "%{$search}%");

        })
        
        
        ->orderBy('issue_date', 'desc')
        ->paginate(10)
        ->withQueryString();

        return view('certificates.index', compact('certificates', 'search'));
    }

    public function create() {

         $animals = Animal::with('tutor')->orderBy('name', 'asc')->get();
 

         return view('certificates.create', compact('animals'));

    }

    public function store(CertificateRequest $request) {
        $data = $request->validated();

        if($request->hasFile('file_path')) {
            $data['file_path'] = $request->file('file_path')->store('certificates', 'public');
        }

        Certificate::create($data);

        return redirect()
        ->route('certificates.index')
        ->with('success', 'Atestado criado com sucesso');

    }

    public function show(Certificate $certificate) {

        $certificate->load(['animal.tutor', 'animal.specie']);

        return view('certificates.show', compact('certificate'));

    }

    public function edit(Certificate $certificate) {
                $animals = Animal::with('tutor')->orderBy('name', 'asc')->get();

        return view('certificates.edit', compact('certificate', 'animals', ));


    }

    public function update(CertificateRequest $request, Certificate $certificate) {

        $data = $request->validated();

        if($request->hasFile('file_path')) {
             if ($certificate->file_path && Storage::disk('public')->exists($certificate->file_path)) {
                Storage::disk('public')->delete($certificate->file_path);
        }

         $data['file_path'] = $request->file('file_path')->store('certificates', 'public');

    }

    $certificate->update($data);

        return redirect()
            ->route('certificates.index')
            ->with('success', 'Dados do atestado e anexo atualizado com sucesso!');
}

    public function destroy(Certificate $certificate) {
        if($certificate->file_path && Storage::disk('public')->exists($certificate->file_path)) {
            Storage::disk('public')->delete($certificate->file_path);
        }
        
         $certificate->delete();

        return redirect()
        ->route('certificates.index')
        ->with('success', 'Atestado e arquivo de anexo foram removidos com sucesso!');

    }

}
