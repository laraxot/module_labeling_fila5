<?php

declare(strict_types=1);

use Illuminate\Support\Str;
use Modules\Labeling\Enums\IdentifierTypeEnum;
use Modules\Labeling\Filament\Resources\IdentifierResource;
use Modules\Labeling\Models\Identifier;
use Modules\Labeling\Tests\TestCase;
use Modules\Xot\Tests\Support\GlobalSearchProbe;

uses(TestCase::class);

/*
 * Ricerca globale degli identificatori per valore (QR, codice a barre, EPC RFID); lo stato compare solo se revocato.
 * Vedi Modules/Xot/docs/wiki/filament-panel-features.md (Ricerca globale).
 */

beforeEach(function (): void {
    app()->setLocale('it');
});

it('finds an identifier by value and marks it when revoked', function (): void {
    $value = 'EPC-'.Str::upper(Str::random(10));
    $identifier = Identifier::factory()->create([
        'value' => $value,
        'active_value' => Identifier::activeValueFor(IdentifierTypeEnum::QR, $value),
    ]);

    $results = GlobalSearchProbe::search(IdentifierResource::class, 'labeling::admin', $value);

    expect($results)->toHaveCount(1)
        ->and($results[0]->title)->toBe($value)
        ->and($results[0]->url)->toContain('/identifiers/'.$identifier->id)
        ->and($results[0]->details)->toBe(['Tipo' => IdentifierTypeEnum::QR->getLabel()]);

    $identifier->forceFill(['is_active' => false, 'active_value' => null, 'revoked_at' => now()])->save();

    expect(GlobalSearchProbe::search(IdentifierResource::class, 'labeling::admin', $value)[0]->details)
        ->toBe(['Tipo' => IdentifierTypeEnum::QR->getLabel(), 'Stato' => 'Revocato']);
});
