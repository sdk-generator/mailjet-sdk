<?php
declare(strict_types=1);

namespace MailjetSDK\Query\V3\REST\Contactslistsignup;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $Contact;

    public int $ContactsList;

    public string $Domain;

    public string $Email;

    public string $LocalPart;

    public int $MaxConfirmAt;

    public int $MaxSignupAt;

    public int $MinConfirmAt;

    public int $MinSignupAt;

    public string $SignupIp;

    public string $Source;

    public int $SourceID;
}
