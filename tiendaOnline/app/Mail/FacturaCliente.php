<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class FacturaCliente extends Mailable
{
    // En FacturaCliente.php
    public $pedido;
    public $pdfOutput;
    public $usuario;

    public function __construct($pedido, $usuario, $pdfOutput)
    {
        $this->pedido = $pedido;
        $this->usuario = $usuario;
        $this->pdfOutput = $pdfOutput;
    }

    public function build()
    {
        return $this->subject('Tu Factura de Compra')
                    ->view('index.factura')  // Vista del correo (opcional)
                    ->attachData($this->pdfOutput, 'factura_pedido.pdf', [
                        'mime' => 'application/pdf',
                    ]);
    }
}


