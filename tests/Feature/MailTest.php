<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MailTest extends TestCase
{
    public function test_can_send_email_using_gmail(): void
    {
        config(['mail.default' => 'smtp']);

        Mail::raw(
            'Este es un correo de prueba de Taller MAU. La configuración SMTP funciona correctamente.',
            function ($message) {
                $message->to('josuesaemontero@icloud.com')
                    ->subject('Prueba SMTP - Taller MAU');
            }
        );

        $this->assertTrue(true);
    }
}
