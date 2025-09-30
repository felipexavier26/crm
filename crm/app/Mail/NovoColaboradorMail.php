<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Colaborador;

class NovoColaboradorMail extends Mailable
{
    use Queueable, SerializesModels;

    public $colaborador;

    /**
     * Cria uma nova instância do e-mail.
     *
     * @param \App\Models\Colaborador $colaborador
     */
    public function __construct(Colaborador $colaborador)
    {
        $this->colaborador = $colaborador;
    }

    /**
     * Constrói o e-mail com assunto e view.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Bem-vindo à empresa!')
                    ->view('emails.novo-colaborador');
    }
}