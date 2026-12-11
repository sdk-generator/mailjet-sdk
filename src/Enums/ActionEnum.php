<?php

declare(strict_types=1);

namespace MailjetSDK\Enums;

/**
 * Action to be performed on the contacts for this list:
 *
 *  * `addforce` - Add the contacts to this list and subscribe all of them. Any contacts already present in the list and unsubscribed from it will be forcibly subscribed once again.
 *
 *  * `addnoforce` - Add the contacts to this list and subscribe them to it. Any contacts already present will retain their subscription status, i.e. if a contact is part of the list, but unsubscribed, it will not be forcibly subscribed again.
 *
 *  * `remove` - Remove the contacts from this list.
 *
 *  * `unsub` - Unsubscribe the contacts from this list.
 *
 * Used by:
 * - NewContactManagecontactslists.ContactsListsItem.Action
 * - NewContactManagemanycontacts.ContactsListsItem.Action
 * - OutputContactManagecontactslists.ContactsListsItem.Action
 * - OutputContactManagemanycontacts.ContactsListsItem.Action
 * - OutputContactslistManageManyContacts.ContactsListsItem.Action
 */
enum ActionEnum: string
{
    case Addforce = 'addforce';
    case Addnoforce = 'addnoforce';
    case Remove = 'remove';
    case Unsub = 'unsub';
}
