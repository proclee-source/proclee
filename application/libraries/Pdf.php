<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * CodeIgniter PDF Library
 *
 * Generate PDF in CodeIgniter applications.
 *
 * @package            CodeIgniter
 * @subpackage        Libraries
 * @category        Libraries
 * @author            CodexWorld
 * @license            https://www.codexworld.com/license/
 * @link            https://www.codexworld.com
 */
// Include autoloader 
require_once APPPATH.'/third_party/dompdf/vendor/autoload.php';
//require_once dirname(__FILE__).'/dompdf/autoload.php';
    
// reference the Dompdf namespace
use Dompdf\Dompdf;

// Reference the Options namespace 
use Dompdf\Options; 

// Reference the Font Metrics namespace 
    use Dompdf\FontMetrics; 
    class Pdf{

        function load($options){
            // Instantiate dompdf class 
            $dompdf = new Dompdf($options); 
            return $dompdf;     
        }
        
        function option(){
            $options = new Options(); 
            return $options;
        }
        
        function font_amt($canvas, $options){
            return new FontMetrics($canvas, $options); 
        }
        
        function test(){
              $options = new Options(); 
               $options->set('isRemoteEnabled', true);
                
                // Instantiate dompdf class 
                $dompdf = new Dompdf($options); 
                 
                // Load HTML content 
               // $dompdf->loadHtml('format.html'); 
                // $fileUrl = APPPATH.'/views/superadmin/formate.php';
                 $fileUrl =  admin_url('formatlayoput');
                 $fileContent = file_get_contents( $fileUrl ) ;
                 $dompdf->load_html($fileContent);
                 // (Optional) Setup the paper size and orientation 
                 $dompdf->setPaper('A4', 'portrait'); 
                 
                // Render the HTML as PDF 
                $dompdf->render(); 
                 
                // Instantiate canvas instance 
                $canvas = $dompdf->getCanvas(); 
                 
                // Instantiate font metrics class 
                $fontMetrics = new FontMetrics($canvas, $options); 
                 
                // Get height and width of page 
                $w = $canvas->get_width(); 
                $h = $canvas->get_height(); 
                 
                // Get font family file 
                $font = $fontMetrics->getFont('times'); 
                 
                // Specify watermark text 
                $text = "Proclee";
               
                // Get height and width of text 
                $txtHeight = $fontMetrics->getFontHeight($font, 200); 
                $textWidth = $fontMetrics->getTextWidth($text, $font, 200); 
                 
                // Set text opacity 
                
                $canvas->set_opacity(.1); 
                 
                // Specify horizontal and vertical position 
                $x = (($w-$textWidth)/2); 
                $y = (($h-$txtHeight)/2); 
                 
                // Writes text at the specified x and y coordinates 
               // $canvas->text($x, $y, $text, $font, 200); 
                  $canvas->text($x+50, $y+150, $text, $font, 250,$color = '#0089ff21', $word_space = 0.0, $char_space = 0.0, $angle = -45); 
                // Output the generated PDF (1 = download and 0 = preview) 
                $dompdf->stream('document.pdf', array("Attachment" => 0));
                
                // instantiate and use the dompdf class
                $pdf = new DOMPDF();
                $CI =& get_instance();
                $CI->dompdf = $pdf;
        }
        public function generate($html, $filename, $stream = FALSE) {
        $options = $this->option();
        $dompdf = $this->load($options);

        // Load HTML content
        $dompdf->loadHtml($html);

        // Set paper size and orientation
        $dompdf->setPaper('A4', 'portrait');

        // Render the HTML as PDF
        $dompdf->render();

        // Add watermark
        $canvas = $dompdf->getCanvas();
        $fontMetrics = $this->font_amt($canvas, $options);
        $font = $fontMetrics->getFont('times');
        $text = "Proclee";
        $txtHeight = $fontMetrics->getFontHeight($font, 200);
        $textWidth = $fontMetrics->getTextWidth($text, $font, 200);
        $w = $canvas->get_width();
        $h = $canvas->get_height();
        $x = (($w - $textWidth) / 2) + 50;
        $y = (($h - $txtHeight) / 2) + 150;
        $canvas->set_opacity(0.1);
        $canvas->text($x, $y, $text, $font, 250, ['r' => 0, 'g' => 137, 'b' => 255, 'alpha' => 0.13], 0.0, 0.0, -45);

        if ($stream) {
            $dompdf->stream(basename($filename), ['Attachment' => 0]);
        } else {
            $output = $dompdf->output();
            file_put_contents($filename, $output);
            return $output;
        }
    }
}

?>


              
                