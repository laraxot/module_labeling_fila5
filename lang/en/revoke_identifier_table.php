<?php

declare(strict_types=1);

/*
 * RevokeIdentifierTableAction: confirmation modal and notification. The button label and icon live in the table file
 * (`identifiers.php`, `actions.revoke`).
 */
return [
    'modal_heading' => 'Revoke identifier :value?',
    'modal_description' => 'The label or tag with this value stops identifying the item right away: scanning it no longer finds it. The value becomes free and can be assigned to something else. Revoking cannot be undone: to identify the item again it needs a new identifier.',
    'submit' => 'Revoke',
    'success' => 'Identifier :value revoked',
];
