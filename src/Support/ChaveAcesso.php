<?php

declare(strict_types=1);

namespace PhpNfseNacional\Support;

/**
 * Chave de acesso da NFS-e: 50 caracteres. Até o leiaute 1.01 eram só dígitos; desde a
 * NT 009 (leiaute 1.02) o ADN gera chaves com letras maiúsculas no final
 * (ex.: ...261200001LIR90). Por isso a validação aceita [0-9A-Z].
 */
final class ChaveAcesso
{
    public const TAMANHO = 50;

    /** Tira espaços, pontos e traços e passa para maiúsculas. */
    public static function normalizar(string $chave): string
    {
        return preg_replace('/[^0-9A-Z]/', '', strtoupper($chave)) ?? '';
    }

    public static function valida(string $chave): bool
    {
        return (bool) preg_match('/^[0-9A-Z]{50}$/', self::normalizar($chave));
    }
}
