<?php
require_once __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as SpDate;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ImportService {

    private static function normalizarTexto(string $val): string {
        $v = trim($val);
        if ($v === '') {
            return '';
        }

        if (function_exists('mb_strtolower')) {
            $v = mb_strtolower($v, 'UTF-8');
        } else {
            $v = strtolower($v);
        }

        $ascii = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $v);
        if ($ascii !== false) {
            $v = $ascii;
        }

        $v = str_replace(['º', '°'], 'o', $v);
        $v = preg_replace('/[^a-z0-9]+/i', ' ', $v);
        $v = preg_replace('/\s+/', ' ', $v);

        return trim($v);
    }

    private static function contieneAlguna(string $haystack, array $needles): bool {
        foreach ($needles as $needle) {
            if ($needle !== '' && str_contains($haystack, $needle)) {
                return true;
            }
        }
        return false;
    }

    public static function normalizarFiscalia(string $val): string {
        $v = strtoupper(trim($val));
        $v = preg_replace('/\s+/', ' ', $v);
        $map = [
            '/^1[\s\-]*F/' => '1 FISCALIA',
            '/^2[\s\-]*F/' => '2 FISCALIA',
            '/^3[\s\-]*F/' => '3 FISCALIA',
            '/^4[\s\-]*F/' => '4 FISCALIA',
        ];
        foreach ($map as $pat => $rep) {
            if (preg_match($pat, $v)) {
                return $rep;
            }
        }
        return $v;
    }

    public static function normalizarDespacho(string $val): string {
        $v = strtoupper(trim($val));
        $v = preg_replace('/\s+/', ' ', $v);
        $map = [
            '/^1[\s\-]*D/'       => '1 D',
            '/^2[\s\-]*D/'       => '2 D',
            '/^3[\s\-]*D/'       => '3 D',
            '/^4[\s\-]*D/'       => '4 D',
            '/DESPACHO[\s\-]*1/' => '1 D',
            '/DESPACHO[\s\-]*2/' => '2 D',
            '/DESPACHO[\s\-]*3/' => '3 D',
            '/DESPACHO[\s\-]*4/' => '4 D',
        ];
        foreach ($map as $pat => $rep) {
            if (preg_match($pat, $v)) {
                return $rep;
            }
        }
        return $v;
    }

    public static function normalizarProceso(string $val): string {
        $v = strtoupper(trim($val));
        if (str_contains($v, 'NO')) {
            return 'NO ARCHIVADO';
        }
        if (str_contains($v, 'ARCH')) {
            return 'ARCHIVADO';
        }
        return $v;
    }

    public static function normalizarFormalizacion(string $val): string {
        $v = strtoupper(trim($val));
        if (in_array($v, ['SI', 'S', '1', 'TRUE', 'YES', 'FORMALIZADO', 'X'], true)) {
            return 'SI';
        }
        if (in_array($v, ['NO', 'N', '0', 'FALSE', 'NO FORMALIZADO', ''], true)) {
            return 'NO';
        }

        $comp = self::normalizarTexto($val);
        if (in_array($comp, ['si', 's', '1', 'true', 'yes', 'formalizado', 'x'], true)) {
            return 'SI';
        }
        if (in_array($comp, ['no', 'n', '0', 'false', 'no formalizado', ''], true)) {
            return 'NO';
        }

        return $v;
    }

    public static function parsearFecha($val): ?array {
        if ($val === null || $val === '') {
            return null;
        }

        if (is_numeric($val)) {
            try {
                $ts = SpDate::excelToTimestamp((float) $val);
                return [
                    'dia'  => (int) date('d', $ts),
                    'mes'  => (int) date('m', $ts),
                    'anio' => (int) date('Y', $ts),
                ];
            } catch (\Exception $e) {
            }
        }

        $v = trim((string) $val);

        if (preg_match('/^(\d{1,2})[\/\-\.](\d{1,2})[\/\-\.](\d{2,4})$/', $v, $m)) {
            $anio = strlen($m[3]) === 2 ? 2000 + (int) $m[3] : (int) $m[3];
            return ['dia' => (int) $m[1], 'mes' => (int) $m[2], 'anio' => $anio];
        }

        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $v, $m)) {
            return ['dia' => (int) $m[3], 'mes' => (int) $m[2], 'anio' => (int) $m[1]];
        }

        $ts = strtotime($v);
        if ($ts !== false) {
            return [
                'dia'  => (int) date('d', $ts),
                'mes'  => (int) date('m', $ts),
                'anio' => (int) date('Y', $ts),
            ];
        }

        return null;
    }

    private static function leerEncabezados(Worksheet $sheet, int $row, int $maxCol): array {
        $headers = [];

        for ($c = 1; $c <= $maxCol; $c++) {
            $coord = Coordinate::stringFromColumnIndex($c) . $row;
            $headers[$c] = self::normalizarTexto((string) $sheet->getCell($coord)->getValue());
        }

        foreach ($sheet->getMergeCells() as $range) {
            [$inicio, $fin] = Coordinate::rangeBoundaries($range);
            if ($inicio[1] !== $row || $fin[1] !== $row) {
                continue;
            }

            $valor = $headers[$inicio[0]] ?? '';
            if ($valor === '') {
                continue;
            }

            for ($c = $inicio[0]; $c <= min($fin[0], $maxCol); $c++) {
                $headers[$c] = $valor;
            }
        }

        return $headers;
    }

    private static function detectarColumnas(Worksheet $sheet, int $maxCol): array {
        $mapa = [];

        $keywords2 = [
            'nro_carpeta'        => ['carpeta fiscal', 'nro caso y o carpeta fiscal', 'nro caso', 'numero caso', 'n caso', 'carpeta', 'caso'],
            'fiscal_responsable' => ['fiscal responsable', 'responsable'],
            'fiscalia'           => ['fiscalia'],
            'despacho'           => ['despacho'],
            'fecha'              => ['fecha'],
            'delito'             => ['delito'],
            'proceso_inmediato'  => ['proceso inmediato', 'proceso'],
            'formalizacion'      => ['formalizacion'],
        ];

        $sections = [
            'prision'       => ['prision preventiva', 'prision'],
            'comparecencia' => ['comparecencia'],
            'sentencia'     => ['sentencia'],
        ];

        $headers2 = self::leerEncabezados($sheet, 2, $maxCol);
        $headers3 = self::leerEncabezados($sheet, 3, $maxCol);

        foreach ($keywords2 as $campo => $kws) {
            foreach ($headers2 as $col => $h) {
                if ($h !== '' && self::contieneAlguna($h, $kws)) {
                    $mapa[$campo] ??= $col;
                    break;
                }
            }
        }

        $sectionCols = [];
        foreach ($sections as $sec => $kws) {
            foreach ($headers2 as $col => $h) {
                if ($h !== '' && self::contieneAlguna($h, $kws)) {
                    $sectionCols[$sec][] = $col;
                }
            }
        }

        if (!empty($sectionCols['prision'])) {
            foreach ($sectionCols['prision'] as $col) {
                $h3 = $headers3[$col] ?? '';
                if (self::contieneAlguna($h3, ['fundado', 'plazo'])) {
                    $mapa['prision_fundado_plazo'] ??= $col;
                } elseif (self::contieneAlguna($h3, ['infundado'])) {
                    $mapa['prision_infundado'] ??= $col;
                } else {
                    $mapa['prision_fundado_plazo'] ??= $col;
                    if (($mapa['prision_fundado_plazo'] ?? null) !== $col) {
                        $mapa['prision_infundado'] ??= $col;
                    }
                }
            }
        }

        if (!empty($sectionCols['comparecencia'])) {
            foreach ($sectionCols['comparecencia'] as $col) {
                $h3 = $headers3[$col] ?? '';
                if (self::contieneAlguna($h3, ['fundado', 'plazo'])) {
                    $mapa['comparecencia_fundado'] ??= $col;
                } elseif (self::contieneAlguna($h3, ['infundado'])) {
                    $mapa['comparecencia_infundado'] ??= $col;
                } else {
                    $mapa['comparecencia_fundado'] ??= $col;
                    if (($mapa['comparecencia_fundado'] ?? null) !== $col) {
                        $mapa['comparecencia_infundado'] ??= $col;
                    }
                }
            }
        }

        if (!empty($sectionCols['sentencia'])) {
            foreach ($sectionCols['sentencia'] as $col) {
                $h3 = $headers3[$col] ?? '';
                if (self::contieneAlguna($h3, ['efectiva'])) {
                    $mapa['sentencia_efectiva'] ??= $col;
                } elseif (self::contieneAlguna($h3, ['suspendida', 'suspend'])) {
                    $mapa['sentencia_suspendida'] ??= $col;
                } else {
                    $mapa['sentencia_efectiva'] ??= $col;
                    if (($mapa['sentencia_efectiva'] ?? null) !== $col) {
                        $mapa['sentencia_suspendida'] ??= $col;
                    }
                }
            }
        }

        return $mapa;
    }

    public static function parsear(string $path): array {
        $spreadsheet = IOFactory::load($path);
        $sheet = $spreadsheet->getActiveSheet();

        $maxRow = $sheet->getHighestRow();
        $maxCol = Coordinate::columnIndexFromString($sheet->getHighestColumn());

        $mapa = self::detectarColumnas($sheet, $maxCol);

        $defaults = [
            'fiscal_responsable'      => 2,
            'fiscalia'                => 3,
            'despacho'                => 4,
            'nro_carpeta'             => 5,
            'fecha'                   => 6,
            'delito'                  => 7,
            'proceso_inmediato'       => 8,
            'formalizacion'           => 9,
            'prision_fundado_plazo'   => 10,
            'prision_infundado'       => 11,
            'comparecencia_fundado'   => 12,
            'comparecencia_infundado' => 13,
            'sentencia_efectiva'      => 14,
            'sentencia_suspendida'    => 15,
        ];
        foreach ($defaults as $campo => $col) {
            $mapa[$campo] ??= $col;
        }

        $filas = [];

        for ($row = 4; $row <= $maxRow; $row++) {
            $hayDato = false;
            for ($c = 1; $c <= min($maxCol, 25); $c++) {
                $coord = Coordinate::stringFromColumnIndex($c) . $row;
                if (trim((string) $sheet->getCell($coord)->getValue()) !== '') {
                    $hayDato = true;
                    break;
                }
            }
            if (!$hayDato) {
                continue;
            }

            $get = function (string $campo) use ($sheet, $mapa, $row) {
                $col = $mapa[$campo] ?? 99;
                $coord = Coordinate::stringFromColumnIndex($col) . $row;
                return trim((string) $sheet->getCell($coord)->getValue());
            };

            $fechaCol = $mapa['fecha'] ?? 6;
            $fechaCoord = Coordinate::stringFromColumnIndex($fechaCol) . $row;
            $fecha = self::parsearFecha($sheet->getCell($fechaCoord)->getValue());

            $datos = [
                'nro_carpeta'             => $get('nro_carpeta'),
                'fiscal_responsable'      => $get('fiscal_responsable'),
                'fiscalia'                => self::normalizarFiscalia($get('fiscalia')),
                'despacho'                => self::normalizarDespacho($get('despacho')),
                'fecha_dia'               => $fecha['dia'] ?? '',
                'fecha_mes'               => $fecha['mes'] ?? '',
                'fecha_anio'              => $fecha['anio'] ?? '',
                'delito'                  => $get('delito'),
                'proceso_inmediato'       => self::normalizarProceso($get('proceso_inmediato')),
                'formalizacion'           => self::normalizarFormalizacion($get('formalizacion')),
                'prision_fundado_plazo'   => $get('prision_fundado_plazo'),
                'prision_infundado'       => $get('prision_infundado'),
                'comparecencia_fundado'   => $get('comparecencia_fundado'),
                'comparecencia_infundado' => $get('comparecencia_infundado'),
                'sentencia_efectiva'      => $get('sentencia_efectiva'),
                'sentencia_suspendida'    => $get('sentencia_suspendida'),
            ];

            $datos['bloque_seleccionado'] = Carpeta::detectarBloque($datos);
            if ($datos['bloque_seleccionado'] !== '' && $datos['formalizacion'] === 'NO') {
                $datos['formalizacion'] = 'SI';
            }

            $filas[] = [
                'fila_excel' => $row,
                'datos'      => $datos,
            ];
        }

        return $filas;
    }

    public static function validarFila(array $fila, Carpeta $modelo): array {
        return $modelo->validar($fila['datos']);
    }
}
