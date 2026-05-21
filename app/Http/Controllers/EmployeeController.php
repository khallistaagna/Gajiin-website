<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class EmployeeController extends Controller
{
    public function index(){
        // mengambil data karyaman melalui model
        $employees = Employee::all();
        return view('employee.index', compact('employees'));
    }
    public function create(){
        return view('employee.create');
    }
    public function store(EmployeeRequest $request){
        // dd($request->all());

        Employee::create($request->validated());
        return redirect()->route('karyawan.index')->with('succes', 'Karyawan berhasil ditambahkan!');
    }

    public function edit($id){
        // mencari data karyawan berdasarkan id
        $employee = Employee::findOrfail($id);
        return view('employee.edit', compact('employee'));
    }

    public function update(EmployeeRequest $request, $id){
        // cari data karyawan yg mau diupdate
        $employee = Employee::findOrFail($id);

        // proses menyimpan data baru
        $employee->update($request->validated());

        return redirect()->route('karyawan.index')->with('succes', 'data berhasil di update');
    }

    public function destroy($id){
        // mengambil data yang mau dihapus berdasarkan variabel id
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect()->route('karyawan.index')->with('succes', 'berhasil menghapus data');
    }
}
