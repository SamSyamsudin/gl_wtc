<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require_once FCPATH . 'vendor/autoload.php';

class M_pdf
{
    // load(), load_a4(), load_c() kept as aliases: controllers call all three.
    // Paper size is set per-page by AddPage() in each controller.
    function load($param = NULL)
    {
        return $this->make();
    }

    function load_a4($param = NULL)
    {
        return $this->make();
    }

    function load_c($param = NULL)
    {
        return $this->make();
    }

    private function make()
    {
        $dir = APPPATH . 'cache/mpdf';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, TRUE);
        }
        return new \Mpdf\Mpdf(array(
            'mode'    => 'utf-8',
            'format'  => 'A4',
            'tempDir' => $dir,
        ));
    }
}
