<?php
class Api_SegmentWordCtl extends Api_Controller
{
    public function index()
    {
        $text = s('text');
        $words_row = Zero_Utils_WordSegmentation::segmentWord($text);

        $this->render('default', $words_row);
    }
}
?>


