<?php

class EmailService
{

    public function send($to, $subject, $message)
    {
        $headers =
            "From: noreply@college.com";

        return mail(
            $to,
            $subject,
            $message,
            $headers
        );
    }

}