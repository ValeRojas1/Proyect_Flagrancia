<?php
class Carpeta {
    private PDO $db;

    const FISCALIAS   = ['1 FISCALIA','2 FISCALIA','3 FISCALIA','4 FISCALIA'];
    const DESPACHOS   = ['1 D','2 D','3 D','4 D'];
    const PROCESOS    = ['ARCHIVADO','NO ARCHIVADO'];
    const BLOQUES     = ['prision','comparecencia','sentencia'];
    const CAMPOS_COND = [
        'prision_fundado_plazo','prision_infundado',
        'comparecencia_fundado','comparecencia_infundado',
        'sentencia_efectiva','sentencia_suspendida',
    ];

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    // ----------------------------------------------------------------
    // Validacion central
    // ----------------------------------------------------------------
    public function validar(array $d): array {
        $e = [];
        $bloquesConDatos = self::bloquesConDatos($d);

        if (empty(trim($d['nro_carpeta']        ?? ''))) $e['nro_carpeta']        = 'Campo obligatorio.';
        if (empty(trim($d['fiscal_responsable'] ?? ''))) $e['fiscal_responsable'] = 'Campo obligatorio.';
        if (empty(trim($d['delito']             ?? ''))) $e['delito']             = 'Campo obligatorio.';

        if (!in_array($d['fiscalia']         ?? '', self::FISCALIAS)) $e['fiscalia']         = 'Valor no permitido.';
        if (!in_array($d['despacho']         ?? '', self::DESPACHOS)) $e['despacho']         = 'Valor no permitido.';
        if (!in_array($d['proceso_inmediato']?? '', self::PROCESOS))  $e['proceso_inmediato'] = 'Valor no permitido.';

        $dia  = (int)($d['fecha_dia']  ?? 0);
        $mes  = (int)($d['fecha_mes']  ?? 0);
        $anio = (int)($d['fecha_anio'] ?? 0);
        if ($dia  < 1 || $dia  > 31)   $e['fecha_dia']  = 'Dia invalido (1-31).';
        if ($mes  < 1 || $mes  > 12)   $e['fecha_mes']  = 'Mes invalido (1-12).';
        if ($anio < 1900 || $anio > 2100) $e['fecha_anio'] = 'Ano invalido.';

        if (($d['proceso_inmediato'] ?? '') === 'NO ARCHIVADO') {
            if (!in_array($d['formalizacion'] ?? '', ['SI','NO'])) {
                $e['formalizacion'] = 'Debe indicar si hay formalizacion.';
            }
            if (($d['formalizacion'] ?? '') !== 'SI' && !empty($bloquesConDatos)) {
                $e['formalizacion'] = 'Si se llenan campos de Prision, Comparecencia o Sentencia, la formalizacion debe ser SI.';
            }
            if (($d['formalizacion'] ?? '') === 'SI') {
                $bloque = $d['bloque_seleccionado'] ?? '';
                if (!in_array($bloque, self::BLOQUES)) {
                    $e['bloque_seleccionado'] = 'Debe seleccionar el tipo de resolucion (Prision, Comparecencia o Sentencia).';
                }
                if (count($bloquesConDatos) > 1) {
                    $e['bloque_seleccionado'] = 'Solo puede tener datos una seccion entre Prision Preventiva, Comparecencia y Sentencia.';
                }
                if (count($bloquesConDatos) === 1 && in_array($bloque, self::BLOQUES) && $bloquesConDatos[0] !== $bloque) {
                    $e['bloque_seleccionado'] = 'El bloque seleccionado no coincide con los datos cargados.';
                }
            }
        }

        return $e;
    }

    // ----------------------------------------------------------------
    // Aplica reglas de negocio al array de datos antes de guardar
    // ----------------------------------------------------------------
    private function aplicarReglasNegocio(array &$d): void {
        $proceso       = $d['proceso_inmediato'] ?? '';
        $formalizacion = $d['formalizacion'] ?? '';
        $bloque        = $d['bloque_seleccionado'] ?? '';

        if ($proceso === 'ARCHIVADO') {
            $d['formalizacion'] = null;
            foreach (self::CAMPOS_COND as $campo) $d[$campo] = null;
            return;
        }

        if ($formalizacion !== 'SI') {
            foreach (self::CAMPOS_COND as $campo) $d[$campo] = null;
            return;
        }

        if ($bloque !== 'prision') {
            $d['prision_fundado_plazo'] = null;
            $d['prision_infundado']     = null;
        }
        if ($bloque !== 'comparecencia') {
            $d['comparecencia_fundado']   = null;
            $d['comparecencia_infundado'] = null;
        }
        if ($bloque !== 'sentencia') {
            $d['sentencia_efectiva']   = null;
            $d['sentencia_suspendida'] = null;
        }
    }

    private static function nullIfEmpty(?string $v): ?string {
        return ($v === null || $v === '') ? null : $v;
    }

    public function insertar(array $d): void {
        $this->aplicarReglasNegocio($d);
        $sql = "INSERT INTO carpetas
                    (nro_carpeta, fiscal_responsable, fiscalia, despacho,
                     fecha_dia, fecha_mes, fecha_anio, delito, proceso_inmediato,
                     formalizacion, prision_fundado_plazo, prision_infundado,
                     comparecencia_fundado, comparecencia_infundado,
                     sentencia_efectiva, sentencia_suspendida)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            trim($d['nro_carpeta']),
            trim($d['fiscal_responsable']),
            $d['fiscalia'],
            $d['despacho'],
            (int)$d['fecha_dia'],
            (int)$d['fecha_mes'],
            (int)$d['fecha_anio'],
            trim($d['delito']),
            $d['proceso_inmediato'],
            $d['formalizacion'],
            self::nullIfEmpty($d['prision_fundado_plazo']   ?? null),
            self::nullIfEmpty($d['prision_infundado']       ?? null),
            self::nullIfEmpty($d['comparecencia_fundado']   ?? null),
            self::nullIfEmpty($d['comparecencia_infundado'] ?? null),
            self::nullIfEmpty($d['sentencia_efectiva']      ?? null),
            self::nullIfEmpty($d['sentencia_suspendida']    ?? null),
        ]);
    }

    public function actualizar(array $d): void {
        $this->aplicarReglasNegocio($d);
        $sql = "UPDATE carpetas SET
                    nro_carpeta=?, fiscal_responsable=?, fiscalia=?, despacho=?,
                    fecha_dia=?, fecha_mes=?, fecha_anio=?, delito=?, proceso_inmediato=?,
                    formalizacion=?, prision_fundado_plazo=?, prision_infundado=?,
                    comparecencia_fundado=?, comparecencia_infundado=?,
                    sentencia_efectiva=?, sentencia_suspendida=?
                WHERE id=?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            trim($d['nro_carpeta']),
            trim($d['fiscal_responsable']),
            $d['fiscalia'],
            $d['despacho'],
            (int)$d['fecha_dia'],
            (int)$d['fecha_mes'],
            (int)$d['fecha_anio'],
            trim($d['delito']),
            $d['proceso_inmediato'],
            $d['formalizacion'],
            self::nullIfEmpty($d['prision_fundado_plazo']   ?? null),
            self::nullIfEmpty($d['prision_infundado']       ?? null),
            self::nullIfEmpty($d['comparecencia_fundado']   ?? null),
            self::nullIfEmpty($d['comparecencia_infundado'] ?? null),
            self::nullIfEmpty($d['sentencia_efectiva']      ?? null),
            self::nullIfEmpty($d['sentencia_suspendida']    ?? null),
            (int)$d['id'],
        ]);
    }

    public function eliminar(int $id): void {
        $this->db->prepare("DELETE FROM carpetas WHERE id=?")->execute([$id]);
    }

    public function buscarPorId(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM carpetas WHERE id=?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function listar(array $filtros = []): array {
        $where = []; $params = [];
        if (!empty($filtros['fiscalia'])) { $where[] = "fiscalia=?"; $params[] = $filtros['fiscalia']; }
        if (!empty($filtros['despacho'])) { $where[] = "despacho=?"; $params[] = $filtros['despacho']; }
        if (!empty($filtros['proceso_inmediato'])) { $where[] = "proceso_inmediato=?"; $params[] = $filtros['proceso_inmediato']; }
        if (!empty($filtros['anio'])) { $where[] = "fecha_anio=?"; $params[] = (int)$filtros['anio']; }

        $sql = "SELECT * FROM carpetas";
        if ($where) $sql .= " WHERE " . implode(" AND ", $where);
        $sql .= " ORDER BY fecha_anio DESC, fecha_mes DESC, fecha_dia DESC, id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function insertarLote(array $filas): array {
        $ok = 0; $errores = [];
        $this->db->beginTransaction();
        try {
            foreach ($filas as $item) {
                try {
                    $this->insertar($item['datos']);
                    $ok++;
                } catch (\Exception $ex) {
                    $errores[] = ['fila' => $item['fila_excel'], 'motivo' => 'Error BD: ' . $ex->getMessage()];
                }
            }
            $this->db->commit();
        } catch (\Exception $ex) {
            $this->db->rollBack();
            throw $ex;
        }
        return ['ok' => $ok, 'errores' => $errores];
    }

    public function dashboardStats(): array {
        $total      = (int)$this->db->query("SELECT COUNT(*) FROM carpetas")->fetchColumn();
        $archivados = (int)$this->db->query("SELECT COUNT(*) FROM carpetas WHERE proceso_inmediato='ARCHIVADO'")->fetchColumn();
        $noArch     = $total - $archivados;

        $stmtF = $this->db->query("SELECT fiscalia, COUNT(*) c FROM carpetas GROUP BY fiscalia ORDER BY fiscalia");
        $porFiscalia = $stmtF->fetchAll();

        $stmtD = $this->db->query("SELECT despacho, COUNT(*) c FROM carpetas GROUP BY despacho ORDER BY despacho");
        $porDespacho = $stmtD->fetchAll();

        $stmtT = $this->db->query(
            "SELECT fecha_anio anio, fecha_mes mes, COUNT(*) c FROM carpetas
             GROUP BY fecha_anio, fecha_mes ORDER BY fecha_anio ASC, fecha_mes ASC LIMIT 24"
        );
        $tendencia = $stmtT->fetchAll();

        $efectivas = (int)$this->db->query(
            "SELECT COUNT(*) FROM carpetas WHERE sentencia_efectiva IS NOT NULL AND sentencia_efectiva <> ''"
        )->fetchColumn();

        return compact('total','archivados','noArch','porFiscalia','porDespacho','tendencia','efectivas');
    }

    public static function detectarBloque(array $d): string {
        if (!empty($d['prision_fundado_plazo']) || !empty($d['prision_infundado'])) return 'prision';
        if (!empty($d['comparecencia_fundado']) || !empty($d['comparecencia_infundado'])) return 'comparecencia';
        if (!empty($d['sentencia_efectiva'])    || !empty($d['sentencia_suspendida']))   return 'sentencia';
        return '';
    }

    private static function bloquesConDatos(array $d): array {
        $bloques = [];
        if (!empty($d['prision_fundado_plazo']) || !empty($d['prision_infundado'])) $bloques[] = 'prision';
        if (!empty($d['comparecencia_fundado']) || !empty($d['comparecencia_infundado'])) $bloques[] = 'comparecencia';
        if (!empty($d['sentencia_efectiva']) || !empty($d['sentencia_suspendida'])) $bloques[] = 'sentencia';
        return $bloques;
    }
}
