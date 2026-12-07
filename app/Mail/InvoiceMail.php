<?php

namespace App\Mail;

use App\Models\Invoice;
use Illuminate\Mail\Mailable;

class InvoiceMail extends Mailable
{
    public $invoice;
    public $pdfPath;

    public function __construct($invoice, $pdfPath)
    {
        $this->invoice = $invoice;
        $this->pdfPath = $pdfPath;
    }

    public function build()
    {
        return $this->subject('Invoice Generated')
            ->view('emails.invoice_mail')
            ->attach($this->pdfPath, [
                'as' => 'Invoice-'.$this->invoice->invoice_number.'.pdf',
                'mime' => 'application/pdf',
            ]);
    }
}