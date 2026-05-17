<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\attendants;
use App\Models\attendant;

class adminController extends Controller
{
    function adminview(){
        $attendants= attendants::orderBy ('created_at','desc')->get();
        return view('admin', compact('attendants'));
    }

    function deleteAttendant(attendant $att,$id){
        $att->find($id)->delete();
        return redirect('admin');
    }

    function updateAttendant(Request $req,$id){

         if ($req['job']){
            $req->validate([
            'name'=>['required','unique:attendants,name,'.$id],
            'phone'=>['required','unique:attendants,phone,'.$id]
            ]);
            attendant::find($id)->update([
                'name'=>$req['name'],
                'phone'=>$req['phone'],
                'job'=>$req['job']
                ]);
        }
        else{
            $req->validate([
            'name'=>['required','unique:attendants,name,'.$id],
            'phone'=>['required','unique:attendants,phone,'.$id]
            ]);
            attendant::find($id)->update([
                'name'=>$req['name'],
                'phone'=>$req['phone']
                ]);
        
    }
    return redirect ('admin');
    }
    public function exportExcel() {
    $attendants = attendant::all();

    $filename = 'attendants.xlsx';

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $output = fopen('php://output', 'w');

    // Header row
    fputcsv($output, ['#', 'Name', 'Phone', 'Job Title', 'Registered At']);

    // Data rows
    foreach ($attendants as $index => $attendant) {
        fputcsv($output, [
            $index + 1,
            $attendant->name,
            $attendant->phone,
            $attendant->job ?? 'N/A',
            $attendant->created_at,
        ]);
    }

    fclose($output);
    exit;
}
public function exportPdf() {
    $attendants = attendant::all();
    $pdf = app('dompdf.wrapper')->loadView('pdf', compact('attendants'));
    return $pdf->download('attendants.pdf');
}
    }