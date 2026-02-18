<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;

class BillingController extends Controller
{

    public function generate()
    {

        $templateKey = 'bir2307_2';

        $config = config("templates.$templateKey");

        $templatePath = storage_path("app/templates/" . $config['file']);

        $spreadsheet = IOFactory::load($templatePath);

        $sheet = $spreadsheet->getSheetByName($config['sheet']);


        // SAMPLE DATA (later from database)
        $data = [

            'payee_name' => 'LAN WIRED INTERNET SERVICES',

            'payee_address' => 'MAGALANG, PAMPANGA',

            'payor_name' => 'DEPED SDO Pampanga',

            'payor_address' => 'HIGH SCHOOL BLVD',

            'description' => 'INTERNET BILL FEBRUARY 2026',

            'amount' => 2500,

            'tax' => 50,

            'payor_sign' => 'STELLA MARIS DAVID',

            'payee_sign' => 'ERIC S. MARISTELA',

        ];


        foreach ($config['fields'] as $field => $cell)
        {

            if(isset($data[$field]))
            {

                $sheet->setCellValue($cell, $data[$field]);

            }

        }


        $fileName = "BIR2307_" . time() . ".xlsx";

        $filePath = storage_path("app/generated/" . $fileName);

        IOFactory::createWriter($spreadsheet, 'Xlsx')->save($filePath);

        return response()->download($filePath);

    }

}
