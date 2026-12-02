<?php

namespace App\Filament\Pages;

use App\Models\NilaiRapor;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class RaporAnak extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|UnitEnum|null $navigationGroup = 'Akademik';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText; 
    
    protected static ?string $navigationLabel = 'Rapor Anak Saya';
    
    // PERBAIKAN: Hapus kata 'static' di sini
    protected string $view = 'filament.pages.rapor-anak';

    public static function canViewAny(): bool
    {
        return auth()->user()->hasRole('orang_tua');
    }

    public ?array $data = [];
    public $raporId;

    public function mount(): void
    {
        $rapor = NilaiRapor::whereHas('siswa', function ($query) {
            $query->where('user_id', auth()->id());
        })->first();

        if ($rapor) {
            $this->raporId = $rapor->id;
            $this->form->fill([
                'refleksi_berkembang' => $rapor->refleksi_berkembang,
                'refleksi_perlu_dikembangkan' => $rapor->refleksi_perlu_dikembangkan,
                'refleksi_langkah_orangtua' => $rapor->refleksi_langkah_orangtua,
            ]);
        }
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('refleksi_berkembang')
                    ->label('1. Hal apa yang sudah berkembang pada diri Ananda?')
                    ->rows(3),
                Textarea::make('refleksi_perlu_dikembangkan')
                    ->label('2. Hal apa saja yang masih perlu dikembangkan pada diri Ananda?')
                    ->rows(3),
                Textarea::make('refleksi_langkah_orangtua')
                    ->label('3. Langkah-langkah apa saja yang dapat ayah/bunda lakukan untuk membantu Ananda?')
                    ->rows(3),
            ])
            ->statePath('data');
    }

    public function simpanRefleksi(): void
    {
        if (!$this->raporId) return;

        $rapor = NilaiRapor::find($this->raporId);
        $rapor->update($this->form->getState());

        Notification::make()
            ->title('Berhasil disimpan!')
            ->success()
            ->send();
    }
}