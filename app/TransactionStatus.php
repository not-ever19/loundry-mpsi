<?php

namespace App;

enum TransactionStatus: string
{
    case Diterima = 'diterima';
    case ProsesCuci = 'proses_cuci';
    case ProsesKering = 'proses_kering';
    case SiapDiambil = 'siap_diambil';
    case Selesai = 'selesai';

    /**
     * @return list<self>
     */
    public static function sequence(): array
    {
        return [
            self::Diterima,
            self::ProsesCuci,
            self::ProsesKering,
            self::SiapDiambil,
            self::Selesai,
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $status): array => [$status->value => $status->label()])
            ->all();
    }

    public static function fromValue(?string $value): ?self
    {
        if ($value === null || $value === '') {
            return null;
        }

        return self::tryFrom($value);
    }

    public function label(): string
    {
        return match ($this) {
            self::Diterima => 'Diterima',
            self::ProsesCuci => 'Proses Cuci',
            self::ProsesKering => 'Proses Kering',
            self::SiapDiambil => 'Siap Diambil',
            self::Selesai => 'Selesai',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Diterima => 'bg-secondary',
            self::ProsesCuci => 'bg-info text-dark',
            self::ProsesKering => 'bg-primary',
            self::SiapDiambil => 'bg-warning text-dark',
            self::Selesai => 'bg-success',
        };
    }

    public function next(): ?self
    {
        $sequence = self::sequence();
        $position = array_search($this, $sequence, true);

        if ($position === false || ! isset($sequence[$position + 1])) {
            return null;
        }

        return $sequence[$position + 1];
    }

    public function canTransitionTo(self $status): bool
    {
        return $this->next() === $status;
    }
}
