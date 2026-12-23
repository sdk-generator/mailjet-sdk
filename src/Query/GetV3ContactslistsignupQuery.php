<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3ContactslistsignupQuery extends QueryParams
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
