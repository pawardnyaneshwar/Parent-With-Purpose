public $protocol   = 'mail';
public $SMTPHost   = 'smtp.gmail.com';
public $SMTPUser   = 'hello@parentwithpurpose.in';
public $SMTPPass   = 'xwermdtmefavbgcq';

public $SMTPPort   = 465;
public $SMTPCrypto = 'ssl';

public $SMTPOptions = [
    'ssl' => [
        'verify_peer'       => false,
        'verify_peer_name'  => false,
        'allow_self_signed' => true,
    ],
];