<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;
use App\Models\Product;
use App\Jobs\ProcessCsvImportJob;
use League\Csv\Reader;

class ImportController extends Controller
{
    public function index()
    {
        return view('upload');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'csv' => 'required|mimes:csv,txt|max:2048'
        ]);

        $file = $request->file('csv');

        $upload = Upload::create([
            'file_name' => $file->getClientOriginalName(),
            'status' => 'pending'
        ]);

        $csv = Reader::createFromPath(
            $file->getPathname(),
            'r'
        );

        $csv->setHeaderOffset(0);

        $records = $csv->getRecords();

        $count = 0;

        foreach ($records as $record) {

            Product::create([

                'upload_id' => $upload->id,

                'title' => $record['Title'] ?? '',

                'description' => $record['Body (HTML)'] ?? '',

                'price' => $record['Variant Price'] ?? 0,

                'sku' => $record['Variant SKU'] ?? '',

                'status' => 'pending'
            ]);

            $count++;
        }

        $upload->update([
            'total_products' => $count
        ]);

        ProcessCsvImportJob::dispatchSync($upload->id);

        return redirect('/dashboard')
            ->with('success',
            'CSV Uploaded Successfully');

            
    }
}