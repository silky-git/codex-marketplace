<?php

namespace Modules\Assets\Http\Controllers;

use ArPHP\I18N\Arabic;
use Illuminate\Support\Str;
use App\Abstracts\Http\Controller;
use Modules\Assets\Models\Allotment;

class Allotments extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:read-assets-allotments')->only('printAllotment', 'pdfAllotment');
    }

    public function printAllotment(Allotment $allotment)
    {
        $view = view('assets::allotments.loan_receipt', compact('allotment'));
        return $view->render();

        // return mb_convert_encoding($view, 'HTML-ENTITIES', 'UTF-8');
    }

    public function pdfAllotment(Allotment $allotment)
    {
        $html = view('assets::allotments.loan_receipt', compact('allotment'));
        $html = $html->render();
        $html = preg_replace_callback('/>([^<]+)</u', function ($m) {
            $text = str_replace('元', '<span class="sar_symbol">元</span>', $m[1]);
            return '>' . $text . '<';
        }, $html);
       // $html = mb_convert_encoding($view->render(), 'HTML-ENTITIES', 'UTF-8');
        $obj = new Arabic();
        $p = $obj->arIdentify($html);

        for ($i = count($p)-1; $i >= 0; $i-=2) {
            $arStr   = substr($html, $p[$i-1], $p[$i] - $p[$i-1]);
            $replace =  $obj->utf8Glyphs($arStr);
            $html    = substr_replace($html, $replace, $p[$i-1], $p[$i] - $p[$i-1]);
        }
        $pdf = app('dompdf.wrapper');
        $pdf->loadHTML($html);

        //$pdf->setPaper('A4', 'portrait');

        $file_name = $this->getFileName($allotment);

        return $pdf->download($file_name);
    }

    private function getFileName(Allotment $allotment, string $separator = '-', string $extension = 'pdf'): string
    {
        return $this->getSafeNumber($allotment, $separator) . $separator . time() . '.' . $extension;
    }

    private function getSafeNumber(Allotment $allotment, string $separator = '-'): string
    {
        return Str::slug($allotment->asset->name, $separator, language()->getShortCode());
    }
}
