<?php

namespace App\Mail;

use Illuminate\Mail\MailManager;

class AuditedMailManager extends MailManager
{
    public function build($config)
    {
        $mailer = parent::build($config);
        $mailer->setSymfonyTransport(new AuditedTransport($mailer->getSymfonyTransport(), $config['name'] ?? 'ondemand'));

        return $mailer;
    }
}
