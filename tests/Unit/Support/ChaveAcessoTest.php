<?php

declare(strict_types=1);

namespace PhpNfseNacional\Tests\Unit\Support;

use PhpNfseNacional\DTO\MotivoCancelamento;
use PhpNfseNacional\Dps\EventoCancelamento;
use PhpNfseNacional\Support\ChaveAcesso;
use PHPUnit\Framework\TestCase;

final class ChaveAcessoTest extends TestCase
{
    private const CHAVE_1_02 = '354780922558709990001110000000000005261200001LIR90';

    public function test_aceita_chave_numerica_e_alfanumerica(): void
    {
        self::assertTrue(ChaveAcesso::valida(str_repeat('1', 50)));
        self::assertTrue(ChaveAcesso::valida(self::CHAVE_1_02));
        self::assertSame(self::CHAVE_1_02, ChaveAcesso::normalizar('35478092255870999000111000000000000526120000 1lir90'));
    }

    public function test_recusa_tamanho_errado(): void
    {
        self::assertFalse(ChaveAcesso::valida('35478092255870999000111000000000000526120000190'));
    }

    public function test_cancelamento_aceita_chave_com_letras(): void
    {
        $evento = new EventoCancelamento(self::CHAVE_1_02, MotivoCancelamento::ErroEmissao, 'Erro na emissão da nota fiscal de teste');

        self::assertSame(self::CHAVE_1_02, $evento->chaveAcesso);
    }
}
