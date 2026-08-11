<?php

namespace App\Mail;

use App\Models\Pedido;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PedidoEnviado extends Mailable
{
    use Queueable, SerializesModels;

    public $pedido;

    /**
     * Crear una nueva instancia del mensaje.
     *
     * @param  Pedido  $pedido
     * @return void
     */
    public function __construct(Pedido $pedido)
    {
        $this->pedido = $pedido;
    }

    /**
     * Construir el mensaje.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Tu pedido ha sido enviado')
                    ->view('emails.pedido_enviado');
    }
}
