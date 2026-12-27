<?php

declare(strict_types=1);

namespace Modules\Labeling\Filament\Resources;

use Filament\Resources\RelationManagers\RelationManager;
use Illuminate\Database\Eloquent\Model;
use Modules\Labeling\Filament\Resources\IdentifierResource\Pages\ListIdentifiers;
use Modules\Labeling\Filament\Resources\IdentifierResource\Pages\ViewIdentifier;
use Modules\Labeling\Models\Identifier;
use Modules\Xot\Filament\Resources\XotBaseResource;

/**
 * Consultazione e revoca: gli identificatori si assegnano con AssignIdentifierAction dalle
 * resource dei modelli Labelable, quindi qui non ci sono create/edit.
 */
class IdentifierResource extends XotBaseResource
{
    protected static ?string $model = Identifier::class;

    /**
     * Ricerca globale per valore dell'identificatore: il contenuto del QR o del codice a barre, l'EPC del tag RFID.
     */
    protected static ?string $recordTitleAttribute = 'value';

    /**
     * @return array<string, string>
     */
    #[\Override]
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        if (! $record instanceof Identifier) {
            return [];
        }

        return static::globalSearchDetails([
            'type' => $record->type,
            'is_active' => $record->is_active ? null : static::trans('global_search.revoked'),
        ]);
    }

    /**
     * @return array<string, class-string<RelationManager>>
     */
    #[\Override]
    public static function getRelations(): array
    {
        return [];
    }

    #[\Override]
    public static function getPages(): array
    {
        return [
            'index' => ListIdentifiers::route('/'),
            'view' => ViewIdentifier::route('/{record}'),
        ];
    }
}
