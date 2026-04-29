<?php
require_once __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ExportController {

    public function exportarXlsx(PDO $conexion): void {
        $stmt = $conexion->query(
            "SELECT * FROM carpetas ORDER BY fecha_anio DESC, fecha_mes DESC, fecha_dia DESC, id DESC"
        );
        $datos = $stmt->fetchAll();

        $sp    = new Spreadsheet();
        $sheet = $sp->getActiveSheet();
        $sheet->setTitle('Cuadro de Flagrancia');

        $colorTitle = 'FFFFFF';
        $colorGreen = 'C6E0B4';
        $colorRed   = 'FF1200';
        $colorBorder = '000000';

        $sheet->mergeCells('B1:O1');
        $sheet->setCellValue('B1', 'REGISTRO DE CASOS POR DELITOS DE FLAGRANCIA');
        $sheet->getStyle('B1:O1')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 12, 'color' => ['rgb' => $colorTitle]],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F1F1F']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => $colorBorder]]],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(26);

        $sheet->mergeCells('A2:A3');
        $sheet->mergeCells('B2:B3');
        $sheet->mergeCells('C2:C3');
        $sheet->mergeCells('D2:D3');
        $sheet->mergeCells('E2:E3');
        $sheet->mergeCells('F2:F3');
        $sheet->mergeCells('G2:G3');
        $sheet->mergeCells('H2:H3');
        $sheet->mergeCells('I2:I3');
        $sheet->mergeCells('J2:K2');
        $sheet->mergeCells('L2:M2');
        $sheet->mergeCells('N2:O2');

        $cabeceras2 = [
            'A2' => 'N°',
            'B2' => 'FISCAL RESPONSABLE',
            'C2' => 'Fiscalia',
            'D2' => 'Despacho',
            'E2' => 'N° Caso Y/O CARPETA FISCAL',
            'F2' => 'Fecha',
            'G2' => 'Delito',
            'H2' => 'Proceso inmediato',
            'I2' => 'Formalizacion',
            'J2' => 'Prision Preventiva',
            'L2' => 'Comparecencia',
            'N2' => 'Sentencia',
        ];
        foreach ($cabeceras2 as $cell => $val) {
            $sheet->setCellValue($cell, $val);
        }

        $cabeceras3 = [
            'J3' => 'Fundado (Plazo)',
            'K3' => 'Infundado',
            'L3' => 'Fundado (Plazo)',
            'M3' => 'Infundado',
            'N3' => 'Efectiva',
            'O3' => 'Suspendida',
        ];
        foreach ($cabeceras3 as $cell => $val) {
            $sheet->setCellValue($cell, $val);
        }

        $styleGreen = [
            'font'      => ['bold' => true, 'color' => ['rgb' => '000000']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $colorGreen]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => $colorBorder]]],
        ];
        $styleRed = [
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $colorRed]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => $colorBorder]]],
        ];

        $sheet->getStyle('A2:I3')->applyFromArray($styleGreen);
        $sheet->getStyle('J2:O3')->applyFromArray($styleRed);
        $sheet->getRowDimension(2)->setRowHeight(28);
        $sheet->getRowDimension(3)->setRowHeight(24);

        $row = 4;
        foreach ($datos as $idx => $d) {
            $fecha = sprintf('%02d/%02d/%04d', $d['fecha_dia'], $d['fecha_mes'], $d['fecha_anio']);
            $sheet->setCellValue("A$row", $idx + 1);
            $sheet->setCellValue("B$row", $d['fiscal_responsable']);
            $sheet->setCellValue("C$row", $d['fiscalia']);
            $sheet->setCellValue("D$row", $d['despacho']);
            $sheet->setCellValue("E$row", $d['nro_carpeta']);
            $sheet->setCellValue("F$row", $fecha);
            $sheet->setCellValue("G$row", $d['delito']);
            $sheet->setCellValue("H$row", $d['proceso_inmediato']);
            $sheet->setCellValue("I$row", $d['formalizacion'] ?? '');
            $sheet->setCellValue("J$row", $d['prision_fundado_plazo'] ?? '');
            $sheet->setCellValue("K$row", $d['prision_infundado'] ?? '');
            $sheet->setCellValue("L$row", $d['comparecencia_fundado'] ?? '');
            $sheet->setCellValue("M$row", $d['comparecencia_infundado'] ?? '');
            $sheet->setCellValue("N$row", $d['sentencia_efectiva'] ?? '');
            $sheet->setCellValue("O$row", $d['sentencia_suspendida'] ?? '');

            $sheet->getStyle("A$row:O$row")->applyFromArray([
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => $colorBorder]]],
            ]);
            $row++;
        }

        $anchos = [
            'A'=>6,'B'=>18,'C'=>12,'D'=>10,'E'=>14,'F'=>14,'G'=>28,'H'=>16,'I'=>14,
            'J'=>14,'K'=>12,'L'=>14,'M'=>12,'N'=>12,'O'=>12,
        ];
        foreach ($anchos as $col => $w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }

        $sheet->freezePane('A4');

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="Cuadro_Flagrancia_' . date('Ymd_His') . '.xlsx"');
        header('Cache-Control: max-age=0');

        (new Xlsx($sp))->save('php://output');
        exit;
    }

    public function descargarPlantilla(): void {
        $sp    = new Spreadsheet();
        $sheet = $sp->getActiveSheet();
        $sheet->setTitle('Plantilla');

        $sheet->mergeCells('B1:O1');
        $sheet->setCellValue('B1', 'REGISTRO DE CASOS POR DELITOS DE FLAGRANCIA');

        $sheet->mergeCells('A2:A3');
        $sheet->mergeCells('B2:B3');
        $sheet->mergeCells('C2:C3');
        $sheet->mergeCells('D2:D3');
        $sheet->mergeCells('E2:E3');
        $sheet->mergeCells('F2:F3');
        $sheet->mergeCells('G2:G3');
        $sheet->mergeCells('H2:H3');
        $sheet->mergeCells('I2:I3');
        $sheet->mergeCells('J2:K2');
        $sheet->mergeCells('L2:M2');
        $sheet->mergeCells('N2:O2');

        $sheet->setCellValue('A2', 'N°');
        $sheet->setCellValue('B2', 'FISCAL RESPONSABLE');
        $sheet->setCellValue('C2', 'Fiscalia');
        $sheet->setCellValue('D2', 'Despacho');
        $sheet->setCellValue('E2', 'N° Caso Y/O CARPETA FISCAL');
        $sheet->setCellValue('F2', 'Fecha');
        $sheet->setCellValue('G2', 'Delito');
        $sheet->setCellValue('H2', 'Proceso inmediato');
        $sheet->setCellValue('I2', 'Formalizacion');
        $sheet->setCellValue('J2', 'Prision Preventiva');
        $sheet->setCellValue('L2', 'Comparecencia');
        $sheet->setCellValue('N2', 'Sentencia');

        $sheet->setCellValue('J3', 'Fundado (Plazo)');
        $sheet->setCellValue('K3', 'Infundado');
        $sheet->setCellValue('L3', 'Fundado (Plazo)');
        $sheet->setCellValue('M3', 'Infundado');
        $sheet->setCellValue('N3', 'Efectiva');
        $sheet->setCellValue('O3', 'Suspendida');

        $anchos = [
            'A'=>6,'B'=>18,'C'=>12,'D'=>10,'E'=>14,'F'=>14,'G'=>28,'H'=>16,'I'=>14,
            'J'=>14,'K'=>12,'L'=>14,'M'=>12,'N'=>12,'O'=>12,
        ];
        foreach ($anchos as $col => $w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }

        $sheet->freezePane('A4');

        $sp->createSheet()->setTitle('Valores Validos');
        $ref = $sp->getSheetByName('Valores Validos');
        $ref->setCellValue('A1', 'CAMPO');
        $ref->setCellValue('B1', 'VALORES ACEPTADOS');

        $validos = [
            ['Fiscalia',          '1 FISCALIA  |  2 FISCALIA  |  3 FISCALIA  |  4 FISCALIA'],
            ['Despacho',          '1 D  |  2 D  |  3 D  |  4 D'],
            ['Proceso Inmediato', 'ARCHIVADO  |  NO ARCHIVADO'],
            ['Formalizacion',     'SI  |  NO   (vacio = NO)'],
            ['Fecha',             'DD/MM/AAAA  o DD-MM-AAAA  o numero serial de Excel'],
            ['',                  ''],
            ['REGLA 1',           'Si Proceso = ARCHIVADO, Formalizacion y columnas J-O deben quedar vacias.'],
            ['REGLA 2',           'Si Proceso = NO ARCHIVADO y Formalizacion = SI, llenar solo una seccion: Prision, Comparecencia o Sentencia.'],
            ['REGLA 3',           'Si Proceso = NO ARCHIVADO y Formalizacion = NO, dejar columnas J-O vacias.'],
        ];
        foreach ($validos as $i => $row) {
            $ref->setCellValue('A' . ($i + 2), $row[0]);
            $ref->setCellValue('B' . ($i + 2), $row[1]);
        }
        $ref->getColumnDimension('A')->setWidth(22);
        $ref->getColumnDimension('B')->setWidth(90);

        $sp->setActiveSheetIndex(0);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="plantilla_flagrancia.xlsx"');
        header('Cache-Control: max-age=0');

        (new Xlsx($sp))->save('php://output');
        exit;
    }
}
