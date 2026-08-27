<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index(Request $request) {
        $search = $request-> get('search');


    }

    public function create() {

    }

    public function store(certificateRequest $request) {
        $data = $request->validated();

        if($request->hasFile('file')) {
            $data['file_path'] => $request->file('file')->store('certificates', 'public');
        }

    }

    public function show() {

    }

    public function edit() {

    }

    public function update() {

    }

    public function destroy() {

    }
}
