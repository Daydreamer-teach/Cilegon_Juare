<?php

namespace App\Filament\Resources\Jabatans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class JabatanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('nama')
                ->options([
                'Kepala bidang' => 'Kepala bidang',
                'Kepala seksi' => 'Kepala seksi',
                'Kepala sub bagian' => 'Kepala sub bagian',
                'sekretaris' => 'sekretaris',
                'Kepala dinas' => 'Kepala dinas'])
                    ->required(),
            ]);
    }
}
