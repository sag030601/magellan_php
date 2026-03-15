<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Http\Request;

class AramcoExcelController extends Controller
{
    public function exportAramcoXlsx($candidate_id)
    {
        
        $candidate = Candidate::find($candidate_id);
        
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('ARAMCO Form');
        $sheet->getDefaultColumnDimension()->setWidth(15);
        $sheet->getColumnDimension('A')->setWidth(25);
        $sheet->getColumnDimension('H')->setWidth(25);
        $sheet->setCellValue('A1', 'ARAMCO');
        $sheet->mergeCells('A1:N1'); 
        
        $headerBorderStyle = [
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
        ];

        $sheet->getStyle('A1:N1')->applyFromArray($headerBorderStyle);

        $headerStyle = [
            'font' => [
                'bold' => true,
                'size' => 16,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ];
        $sheet->getStyle('A1')->applyFromArray($headerStyle);
        $currentRow = 1;
        
        // Helper function to write a row
        $writeRow = function(array $data) use ($sheet, &$currentRow) {
            $col = 'A';
            foreach ($data as $value) {
                $sheet->setCellValue($col . $currentRow, $value);
                $col++;
            }
            $currentRow++;
        };
        
        $currentRow++; 
        $data = [
            ['Full Name', '', '', '', '', '', '', '', ''],
            ['Designation', '', '', '', '', '', '', '', ''],
            ['Date/ Place of Birth', '', '', '', '', '', '', '', ''],
            ['Nationality', '', '', '', '', '', '', '', ''],
            ['Religion', '', '', '', '', '', '', '', ''],
            ['Education :', '', '', '', '', '', '', '', ''],
            ['Passport No.', '', '', '', '', '', '', '', ''],
            ['Date/ Place of issue', '', '', '', '', '', '', '', 'Blood Group'],
            ['Date of expiry', '', '', '', '', '', '', '', 'Nearest regional airport'],
            ['National Seaman Book No.', '', '', '', '', '', '', '', 'Contact telephone/ fax nos.'],
            ['Date/ Place of issue', '', '', '', '', '', '', '', 'E-Mail Contact'],
            ['Date of expiry', '', '', '', '', '', '', '', 'Permanent Address'],
            ['National Certificate No.', '', '', '', '', '', '', '', ''],
            ['Date of issue', '', '', '', '', '', '', '', 'Fathers name'],
            ['Date of expiry', '', '', '', '', '', '', '', 'Mothers name'],
            ['National GOC/GIDSS', '', '', '', '', '', '', '', 'Next of Kin/ Relationship'],
            ['Date of issue', '', '', '', '', '', '', '', 'Martial Status'],
            ['Date of expiry', '', '', '', '', '', '', '', 'Name of Spouse/If Married'],
            ['DP Certificate', '', '', '', '', '', '', '', 'Children names & DOB :'],
            ['Date of issue', '', '', '', '', '', '', '', '',],
            ['Date of expiry', '', '', '', '', '', '', '', '',],
            ['', '', '', '', '', '', '', '', 'Coverall Size:'],
            ['Approved Marlins test', '', '', '', '', '', '', '', 'Safety shoe size:'],
        ];
        $borderStyle = [
            'borders' => [
                'bottom' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
        ];
        
        foreach ($data as $row) {
            $rightFieldIndex = count($row) - 1;
            
            $leftData = array_slice($row, 0, $rightFieldIndex);
            $rightField = isset($row[$rightFieldIndex]) ? $row[$rightFieldIndex] : '';

            // 1. Set the label in Column A
            $sheet->setCellValue('A' . $currentRow, $leftData[0] ?? '');
            
            // 2. ALWAYS apply the border style to the left input fields (C to F)
            // This ensures 'Full Name', 'Designation', etc., get the underline.
            $sheet->getStyle('C' . $currentRow . ':F' . $currentRow)->applyFromArray($borderStyle);

            // 3. If a right-side label exists, set it in Column H and apply border to its input fields.
            if (!empty($rightField)) {
                $sheet->setCellValue('H' . $currentRow, $rightField);
                
                // Apply border to the right-side input fields (I to L) 
                // Based on the image, the input for H starts at I, and continues to L.
                $sheet->getStyle('I' . $currentRow . ':L' . $currentRow)->applyFromArray($borderStyle);
            }
            
            $currentRow++;
        }

        $currentRow++;

        $allCourses = [
            ['BST (EFA, FPFF, PST & PSSR)', '', '', '', '', '', 'Issue Date', '', '', '', 'Expiry Date'],
            ['AFF (Advance Fire Fighting)', '', '', '', '', '', 'Issue Date', '', '', '', 'Expiry Date'],
            ['PSCRB (Survival Craft)', '', '', '', '', '', 'Issue Date', '', '', '', 'Expiry Date'],
            ['MFA (Medical First Aid)', '', '', '', '', '', 'Issue Date', '', '', '', 'Expiry Date'],
            ['MECA (Medical Care)', '', '', '', '', '', 'Issue Date', '', '', '', 'Expiry Date'],
            [], 
            ['SAT (Security Awareness)', '', '', '', '', '', 'Issue Date', '', '', '', 'Expiry Date'],
            ['ECDIS', '', '', '', '', '', 'Issue Date', '', '', '', 'Expiry Date'],
            ['Bridge Resource Management', '', '', '', '', '', 'Issue Date', '', '', '', 'Expiry Date'],
            ['Engine Room Resource Management', '', '', '', '', '', 'Issue Date', '', '', '', 'Expiry Date'],
            ['Leadership Management', '', '', '', '', '', 'Issue Date', '', '', '', 'Expiry Date'],
            ['ARPA / RADAR', '', '', '', '', '', 'Issue Date', '', '', '', 'Expiry Date'],
            ['SSO (Ship Security Officer)', '', '', '', '', '', 'Issue Date', '', '', '', 'Expiry Date'],
            ['SaSO (Ship Safety Officer)', '', '', '', '', '', 'Issue Date', '', '', '', 'Expiry Date'],
            ['FRB (Fast Rescue Boat)', '', '', '', '', '', 'Issue Date', '', '', '', 'Expiry Date'],
            ['AHTS Simulator', '', '', '', '', '', 'Issue Date', '', '', '', 'Expiry Date'],
            [], 
            ['Flag Endorsement (MI)', '', '', '', '', '', 'Issue Date', '', '', '', 'Expiry Date'],
            ['Flag Seamans book (MI)', '', '', '', '', '', 'Issue Date', '', '', '', 'Expiry Date'],
        ];

        foreach ($allCourses as $courseRow) {
            if (!empty($courseRow)) {
                $writeRow($courseRow, 'A');
                $rowToBorder = $currentRow - 1;
                
                // Apply borders to the input fields of the certificate section
                $sheet->getStyle('C' . $rowToBorder . ':F' . $rowToBorder)->applyFromArray($borderStyle);
                $sheet->getStyle('I' . $rowToBorder . ':J' . $rowToBorder)->applyFromArray($borderStyle);
                $sheet->getStyle('L' . $rowToBorder . ':M' . $rowToBorder)->applyFromArray($borderStyle);
            } else {
                $currentRow++; 
            }
        }

        $currentRow += 2; 

        $sheet->setCellValue('J' . $currentRow, 'Employee Signature :');
        $sheet->mergeCells('K' . $currentRow . ':M' . $currentRow);

        $signatureStyle = [
            'borders' => [
                'bottom' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
        ];
        $sheet->getStyle('K' . $currentRow . ':M' . $currentRow)->applyFromArray($signatureStyle);

        $currentRow++; 

        // =================================================================================================
        // START NEW WORK EXPERIENCE SECTION
        // =================================================================================================

        // --- Page 2 Header (ARAMCO) ---
        $startRowWorkExperienceHeader = $currentRow; 
        $sheet->mergeCells('A' . $startRowWorkExperienceHeader . ':N' . $startRowWorkExperienceHeader);
        $sheet->setCellValue('A' . $startRowWorkExperienceHeader, 'ARAMCO');
        $sheet->getStyle('A' . $startRowWorkExperienceHeader)->applyFromArray($headerStyle); 
        $sheet->getStyle('A' . $startRowWorkExperienceHeader . ':N' . $startRowWorkExperienceHeader)->applyFromArray($headerBorderStyle); 

        $currentRow++; 
        $sheet->setCellValue('A' . $currentRow, 'NAME:');
        $sheet->setCellValue('H' . $currentRow, 'DESIGNATION:');
        $sheet->mergeCells('B' . $currentRow . ':G' . $currentRow);
        $sheet->mergeCells('I' . $currentRow . ':N' . $currentRow);
        
        // Add bottom border for input fields (NAME and DESIGNATION)
        $sheet->getStyle('B' . $currentRow . ':G' . $currentRow)->applyFromArray($borderStyle);
        $sheet->getStyle('I' . $currentRow . ':N' . $currentRow)->applyFromArray($borderStyle);

        $currentRow++; 
        $sheet->setCellValue('A' . $currentRow, 'WORK EXPERIENCE:');
        $sheet->mergeCells('A' . $currentRow . ':N' . $currentRow);
        $sheet->getStyle('A' . $currentRow)->applyFromArray(['font' => ['bold' => true]]); 

        $currentRow++; // Start of table headers (Row 1 of 2)

        $tableHeaderStyle = [
            'font' => ['bold' => true, 'size' => 10],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFDDDDDD'], // Light gray background
            ],
        ];

        // Header Row 1 
        $header1 = [
            'Company', 'Designation', 'Name of the Vessel', 'Vessel Type', 
            'Period of Service', '', // E-F
            'Duration of Sea time', '', // G-H
            'Deck. Dept list / GRT / Engine Dept. list KW propulsion power & type of engine', '', '', // I-K
            'Area Worked (Field / Charterer)', 
            'Offshore Vessel Duties (AHTS/FSV/PSV/OSV/JACK UP BARGE etc)', '' // M-N
        ];
        $col = 'A';
        foreach ($header1 as $value) {
            $sheet->setCellValue($col . $currentRow, $value);
            $col++;
        }

        // Merge cells for Row 1
        $sheet->mergeCells('E' . $currentRow . ':F' . $currentRow);
        $sheet->mergeCells('G' . $currentRow . ':H' . $currentRow);
        $sheet->mergeCells('I' . $currentRow . ':K' . $currentRow);
        $sheet->mergeCells('M' . $currentRow . ':N' . $currentRow);

        $currentRow++; // Start of table headers (Row 2 of 2)

        // Header Row 2 - Only writing values for non-merged cells from previous row
        $header2 = [
            'A' => '', 'B' => '', 'C' => '', 'D' => '', 
            'E' => 'From', 'F' => 'To', 'G' => 'Months', 'H' => 'Days', 
            'I' => 'GRT / BHP', 'J' => 'Propulsion power &', 'K' => 'type of engine', 
            'L' => '', 'M' => '', 'N' => ''
        ];
        $col = 'A';
        foreach ($header2 as $key => $value) {
            if (!empty($value)) {
                $sheet->setCellValue($key . $currentRow, $value);
            }
        }

        // Merge single cells from Row 1 down to Row 2 (A, B, C, D, L)
        $startRow = $currentRow - 1; 
        $endRow = $currentRow; 
        $columnsToMergeDown = ['A', 'B', 'C', 'D', 'L'];
        foreach ($columnsToMergeDown as $col) {
            $sheet->mergeCells($col . $startRow . ':' . $col . $endRow);
        }
        // Merge M-N block from Row 1 down to Row 2
        $sheet->mergeCells('M' . $startRow . ':N' . $endRow);

        // Apply header style and borders to the full header range
        $sheet->getStyle('A' . $startRow . ':N' . $endRow)->applyFromArray($tableHeaderStyle);

        $currentRow++; // Start of dynamic data rows

        // --- Dynamic Data Insertion Block ---
        $dataBorderStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
        ];

        /* |======================================================================|
        |          <<< START: INSERT YOUR DYNAMIC RECORDS LOOP HERE >>>          |
        |======================================================================|
        */

        // --- Data Structure Example (Commented Out) ---
        /*
        $workRecords = [
            [
                'company' => 'ABC Marine', 'designation' => 'Chief Engineer', 'vessel' => 'MV Triton', 
                'type' => 'AHTS', 'from' => '2020-01-01', 'to' => '2020-06-30', 'months' => 6, 'days' => 0,
                'grt_bhp' => '3500 GRT / 8000 BHP', 'propulsion_type' => 'Diesel Electric', 'area' => 'Persian Gulf',
                'duties' => 'DP Operations / Engine Watch',
            ],
            [
                'company' => 'XYZ Shipping', 'designation' => '2nd Officer', 'vessel' => 'M/T Polaris', 
                'type' => 'Oil Tanker', 'from' => '2019-05-01', 'to' => '2019-11-30', 'months' => 7, 'days' => 0,
                'grt_bhp' => '15000 DWT', 'propulsion_type' => 'Slow Speed Diesel', 'area' => 'Far East',
                'duties' => 'Navigation Watch / Cargo Ops',
            ],
            // Add more records here...
        ];
        */

        // --- Example Data (Replace this with your actual data fetch logic) ---
        // If you fetch data from a database, assign it to $workRecords here.
        $workRecords = []; // Assume empty for a clean template, but replace with real data

        foreach ($workRecords as $record) {
            // Column A: Company
            $sheet->setCellValue('A' . $currentRow, $record['company'] ?? ''); 
            
            // Column B: Designation
            $sheet->setCellValue('B' . $currentRow, $record['designation'] ?? ''); 
            
            // Column C: Name of the Vessel
            $sheet->setCellValue('C' . $currentRow, $record['vessel'] ?? ''); 

            // Column D: Vessel Type
            $sheet->setCellValue('D' . $currentRow, $record['type'] ?? ''); 
            
            // Column E: Period of Service (From)
            $sheet->setCellValue('E' . $currentRow, $record['from'] ?? '');
            
            // Column F: Period of Service (To)
            $sheet->setCellValue('F' . $currentRow, $record['to'] ?? ''); 

            // Column G: Duration of Sea time (Months)
            $sheet->setCellValue('G' . $currentRow, $record['months'] ?? ''); 

            // Column H: Duration of Sea time (Days)
            $sheet->setCellValue('H' . $currentRow, $record['days'] ?? ''); 

            // Column I: GRT / BHP
            $sheet->setCellValue('I' . $currentRow, $record['grt_bhp'] ?? '');
            
            // Column J: Propulsion power &
            $sheet->setCellValue('J' . $currentRow, $record['propulsion_type'] ?? '');
            
            // Column K: type of engine (often left blank or merged, but we fill for structure)
            $sheet->setCellValue('K' . $currentRow, $record['engine_type'] ?? ''); 
            
            // Column L: Area Worked (Field / Charterer)
            $sheet->setCellValue('L' . $currentRow, $record['area'] ?? '');
            
            // Column M: Offshore Vessel Duties (M-N are merged in header, using M to start)
            $sheet->setCellValue('M' . $currentRow, $record['duties'] ?? ''); 
            
            // Apply the required internal borders for the row
            $sheet->getStyle('A' . $currentRow . ':N' . $currentRow)->applyFromArray($dataBorderStyle);
            
            // Increment the row counter for the next record
            $currentRow++; 
        }
        
        // Ensure a few blank rows if the data is empty (for a nice template look)
        $MIN_ROWS = 5; 
        while ($currentRow < $startRow + 3 + $MIN_ROWS) {
            $sheet->getStyle('A' . $currentRow . ':N' . $currentRow)->applyFromArray($dataBorderStyle);
            $currentRow++;
        }


        /*
        |======================================================================|
        |           <<< END: INSERT YOUR DYNAMIC RECORDS LOOP HERE >>>           |
        |======================================================================|
        */

        $totalMonthsRow = $currentRow;

        $sheet->setCellValue('A' . $totalMonthsRow, 'Total number of Months / Days served onboard');
        $sheet->mergeCells('A' . $totalMonthsRow . ':G' . $totalMonthsRow);
        $sheet->getStyle('A' . $totalMonthsRow)->applyFromArray(['font' => ['bold' => true]]);

        // Add 0.00 and 0 fields for Months/Days
        $sheet->setCellValue('H' . $totalMonthsRow, '0.00');
        $sheet->setCellValue('I' . $totalMonthsRow, '0');
        $sheet->getStyle('H' . $totalMonthsRow . ':I' . $totalMonthsRow)->applyFromArray([
            'font' => ['bold' => true], 
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ]
        ]);
        
        $summaryBorder = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
        ];
        $sheet->getStyle('A' . $totalMonthsRow . ':I' . $totalMonthsRow)->applyFromArray($summaryBorder);


        // Employee Signature on the right side
        $sheet->setCellValue('J' . $totalMonthsRow, 'Employee Signature :');
        $sheet->mergeCells('K' . $totalMonthsRow . ':M' . $totalMonthsRow);
        $sheet->getStyle('K' . $totalMonthsRow . ':M' . $totalMonthsRow)->applyFromArray($signatureStyle);

        // =================================================================================================
        // END NEW WORK EXPERIENCE SECTION
        // =================================================================================================
            
        // The final row of the entire document is now $totalMonthsRow
        $formEndRow = $totalMonthsRow; 
        
        $blueBorderStyle = [
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM,
                    'color' => ['argb' => 'FF007BFF'],
                ],
            ],
        ];
        
        // APPLY THE BLUE BORDER TO THE ENTIRE EXTENDED FORM
        $sheet->getStyle('A1:N' . $formEndRow)->applyFromArray($blueBorderStyle);

        $filename = "aramco.xlsx";
        
        ob_end_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        
        $writer->save('php://output');
        exit;
    }
}
