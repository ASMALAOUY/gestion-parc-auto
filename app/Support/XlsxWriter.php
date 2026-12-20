<?php

namespace App\Support;

use Carbon\CarbonInterface;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

/**
 * Générateur de fichiers Excel (.xlsx) sans dépendance externe.
 *
 * Une feuille, une ligne d'en-tête mise en forme, filtres automatiques, volet figé
 * et largeurs de colonnes adaptées. Les dates, montants et entiers gardent leur type
 * (Excel peut donc trier et additionner).
 *
 * Colonnes : ['titre' => 'Immatriculation', 'type' => 'texte|entier|montant|date', 'largeur' => 18]
 */
class XlsxWriter
{
    private const STYLE_ENTETE = 1;
    private const STYLE_DATE = 2;
    private const STYLE_MONTANT = 3;
    private const STYLE_ENTIER = 4;

    public function __construct(
        private string $feuille,
        private array $colonnes,
        private array $lignes,
    ) {
    }

    public function telecharger(string $nomFichier): BinaryFileResponse
    {
        $chemin = tempnam(sys_get_temp_dir(), 'xlsx');
        $this->ecrire($chemin);

        return response()->download(
            $chemin,
            $nomFichier,
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        )->deleteFileAfterSend(true);
    }

    public function ecrire(string $chemin): void
    {
        $zip = new ZipArchive();

        if ($zip->open($chemin, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException("Impossible de créer le fichier Excel.");
        }

        $zip->addFromString('[Content_Types].xml', $this->contentTypes());
        $zip->addFromString('_rels/.rels', $this->relsRacine());
        $zip->addFromString('xl/workbook.xml', $this->classeur());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->relsClasseur());
        $zip->addFromString('xl/styles.xml', $this->styles());
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->feuilleXml());
        $zip->close();
    }

    // ------------------------------------------------------------ Feuille

    private function feuilleXml(): string
    {
        $nbColonnes = count($this->colonnes);
        $derniere = $this->nomColonne($nbColonnes);
        $nbLignes = count($this->lignes) + 1;

        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $xml .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
        $xml .= '<sheetViews><sheetView workbookViewId="0" showGridLines="1"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>';
        $xml .= '<sheetFormatPr defaultRowHeight="15"/>';

        $xml .= '<cols>';
        foreach ($this->colonnes as $i => $col) {
            $n = $i + 1;
            $xml .= sprintf('<col min="%d" max="%d" width="%s" customWidth="1"/>', $n, $n, $col['largeur'] ?? 16);
        }
        $xml .= '</cols>';

        $xml .= '<sheetData>';

        // En-tête
        $xml .= '<row r="1" ht="22" customHeight="1">';
        foreach ($this->colonnes as $i => $col) {
            $xml .= $this->celluleTexte($this->nomColonne($i + 1).'1', $col['titre'], self::STYLE_ENTETE);
        }
        $xml .= '</row>';

        // Données
        foreach ($this->lignes as $r => $ligne) {
            $numero = $r + 2;
            $xml .= '<row r="'.$numero.'">';

            foreach ($this->colonnes as $i => $col) {
                $ref = $this->nomColonne($i + 1).$numero;
                $xml .= $this->cellule($ref, $ligne[$i] ?? null, $col['type'] ?? 'texte');
            }

            $xml .= '</row>';
        }

        $xml .= '</sheetData>';
        $xml .= '<autoFilter ref="A1:'.$derniere.$nbLignes.'"/>';
        $xml .= '<pageMargins left="0.7" right="0.7" top="0.75" bottom="0.75" header="0.3" footer="0.3"/>';
        $xml .= '</worksheet>';

        return $xml;
    }

    private function cellule(string $ref, mixed $valeur, string $type): string
    {
        if ($valeur === null || $valeur === '') {
            return '';
        }

        return match ($type) {
            'date' => $valeur instanceof CarbonInterface
                ? sprintf('<c r="%s" s="%d"><v>%s</v></c>', $ref, self::STYLE_DATE, $this->serialExcel($valeur))
                : $this->celluleTexte($ref, (string) $valeur),
            'montant' => sprintf('<c r="%s" s="%d"><v>%s</v></c>', $ref, self::STYLE_MONTANT, (float) $valeur),
            'entier' => sprintf('<c r="%s" s="%d"><v>%d</v></c>', $ref, self::STYLE_ENTIER, (int) $valeur),
            default => $this->celluleTexte($ref, (string) $valeur),
        };
    }

    private function celluleTexte(string $ref, string $texte, int $style = 0): string
    {
        // Neutralise l'injection de formules (=, +, -, @) dans les cellules de texte libres.
        if ($style === 0 && $texte !== '' && in_array($texte[0], ['=', '+', '-', '@'], true) && ! is_numeric($texte)) {
            $texte = "'".$texte;
        }

        return sprintf(
            '<c r="%s"%s t="inlineStr"><is><t xml:space="preserve">%s</t></is></c>',
            $ref,
            $style ? ' s="'.$style.'"' : '',
            htmlspecialchars($texte, ENT_XML1 | ENT_QUOTES, 'UTF-8')
        );
    }

    /** Numéro de série Excel (jours depuis le 30/12/1899). */
    private function serialExcel(CarbonInterface $date): int
    {
        return (int) \Carbon\Carbon::create(1899, 12, 30, 0, 0, 0, 'UTC')
            ->diffInDays(\Carbon\Carbon::create($date->year, $date->month, $date->day, 0, 0, 0, 'UTC'));
    }

    private function nomColonne(int $n): string
    {
        $nom = '';
        while ($n > 0) {
            $reste = ($n - 1) % 26;
            $nom = chr(65 + $reste).$nom;
            $n = intdiv($n - 1, 26);
        }

        return $nom;
    }

    // ------------------------------------------------------------ Parties fixes du paquet

    private function contentTypes(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'</Types>';
    }

    private function relsRacine(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>';
    }

    private function classeur(): string
    {
        $nom = htmlspecialchars(mb_substr($this->feuille, 0, 31), ENT_XML1 | ENT_QUOTES, 'UTF-8');

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets><sheet name="'.$nom.'" sheetId="1" r:id="rId1"/></sheets>'
            .'</workbook>';
    }

    private function relsClasseur(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>';
    }

    private function styles(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<numFmts count="2"><numFmt numFmtId="164" formatCode="dd/mm/yyyy"/><numFmt numFmtId="165" formatCode="#,##0.00"/></numFmts>'
            .'<fonts count="2">'
            .'<font><sz val="11"/><name val="Calibri"/></font>'
            .'<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            .'</fonts>'
            .'<fills count="3">'
            .'<fill><patternFill patternType="none"/></fill>'
            .'<fill><patternFill patternType="gray125"/></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FF17458F"/><bgColor indexed="64"/></patternFill></fill>'
            .'</fills>'
            .'<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="5">'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            .'<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            .'<xf numFmtId="164" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1" applyAlignment="1"><alignment horizontal="left"/></xf>'
            .'<xf numFmtId="165" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/>'
            .'<xf numFmtId="3" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/>'
            .'</cellXfs>'
            .'<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            .'</styleSheet>';
    }
}
