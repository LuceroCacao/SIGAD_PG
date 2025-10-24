<?php

namespace App\Http\Controllers;

use App\Exports\UsersExport;
use App\Imports\UsersImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExcelController extends Controller
{
    public function exportUsers()
    {
        return Excel::download(new UsersExport, 'users.xlsx');
    }

    public function importUsers(Request $request)
    {
        $request->validate([
            'file' => ['required','file','mimes:xlsx,xls,csv']
        ]);

        Excel::import(new UsersImport, $request->file('file'));

        return response()->json(['ok' => true, 'message' => 'Usuarios importados']);
    }
}
