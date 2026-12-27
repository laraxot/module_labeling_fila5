<?php

declare(strict_types=1);

namespace Modules\Labeling\Filament\Actions;

use Filament\Notifications\Notification;
use Modules\Labeling\Actions\RevokeIdentifierAction;
use Modules\Labeling\Models\Identifier;
use Modules\Xot\Actions\GetTransKeyAction;
use Modules\Xot\Filament\Actions\XotBaseAction;

/**
 * Azione di riga «Revoca» di un identificatore (RevokeIdentifierAction): irreversibile, quindi nel menu "⋮" con un
 * modale di conferma che spiega le conseguenze. Etichetta e icona dal file della tabella (`identifiers.actions.revoke`,
 * via Lang), titolo, descrizione del modale e notifica da `lang/{locale}/revoke_identifier_table.php`.
 *
 * Abilita' `update` di IdentifierPolicy; visibile solo sugli identificatori attivi.
 */
class RevokeIdentifierTableAction extends XotBaseAction
{
    public static function getDefaultName(): ?string
    {
        return 'revoke';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->icon('heroicon-o-no-symbol')
            ->color('danger')
            ->inRecordActionsMenu()
            ->requiresConfirmation()
            ->authorize('update')
            ->modalHeading(static fn (Identifier $record): string => self::text('modal_heading', ['value' => $record->value]))
            ->modalDescription(self::text('modal_description'))
            ->modalSubmitActionLabel(self::text('submit'))
            ->visible(static fn (Identifier $record): bool => $record->is_active)
            ->action(static function (Identifier $record): void {
                app(RevokeIdentifierAction::class)->execute($record);

                Notification::make()->success()->title(self::text('success', ['value' => $record->value]))->send();
            });
    }

    /**
     * @param  array<string, string>  $replace
     */
    private static function text(string $key, array $replace = []): string
    {
        $fullKey = app(GetTransKeyAction::class)->execute(static::class).'.'.$key;
        $value = __($fullKey, $replace);

        return \is_string($value) ? $value : $fullKey;
    }
}
