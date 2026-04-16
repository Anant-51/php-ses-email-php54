<?php

require 'vendor/autoload.php';

use Aws\Common\Aws;
$dotenv = new Dotenv\Dotenv(__DIR__);
$dotenv->load();

$aws = Aws::factory(array(
    'key'    => $_ENV['AWS_ACCESS_KEY_ID'],
    'secret' => $_ENV['AWS_SECRET_ACCESS_KEY'],
    'region' => 'us-east-1'
));

$sesClient = $aws->get('ses');

$params = array(
    'Source'      => 'info@weekly-events.com',
    'Destination' => array(
        'ToAddresses' => array('anantkumarsingh5000@gmail.com')
    ),
    'Message' => array(
        'Subject' => array(
            'Data' => 'Hello from AWS SES!'
        ),
        'Body' => array(
            'Text' => array(
                'Data' => 'This is a plain text email.'
            )
        )
    )
);

try {
    $result = $sesClient->sendEmail($params);
    echo "Email sent! Message ID: " . $result->get('MessageId');
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}