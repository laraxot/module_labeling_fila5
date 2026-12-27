<?php

declare(strict_types=1);

/*
 * RevokeIdentifierTableAction: modale di conferma e notifica. Etichetta e icona del bottone stanno nel file della
 * tabella (`identifiers.php`, `actions.revoke`).
 */
return [
    'modal_heading' => 'Revocare l\'identificatore :value?',
    'modal_description' => 'L\'etichetta o il tag con questo valore smette subito di identificare l\'elemento: chi lo scansiona non lo trova piu\'. Il valore torna libero e puo\' essere assegnato ad altro. La revoca non si annulla: per identificare di nuovo l\'elemento serve un nuovo identificatore.',
    'submit' => 'Revoca',
    'success' => 'Identificatore :value revocato',
];
