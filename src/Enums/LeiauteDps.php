<?php

declare(strict_types=1);

namespace PhpNfseNacional\Enums;

/**
 * Versão do leiaute/XSD do DPS aceita pelo SEFIN Nacional.
 *
 * O SEFIN publicou em 20/10/2026 um schema novo na produção restrita
 * (homologação), enquanto a produção segue no anterior. Os dois ficam
 * versionados em `docs/schemas/` (ver `docs/README.md`).
 *
 * Diferenças que o `DpsBuilder` trata:
 *
 * | Ponto            | V1_01 (produção)          | V1_01_PRODREST (homologação)         |
 * |------------------|---------------------------|--------------------------------------|
 * | `finNFSe`        | dentro de `<IBSCBS>`      | em `infDPS`, após `tpEmit`, sempre   |
 * | `cServ`          | `xDescServ` → `cNBS`      | `cNBS` → `xDescServ`                 |
 * | dedução da BC    | `vDedRed` (`vDR`/`pDR`)   | `vAjusteBC` (`vAjusteBCISSQN`/`pAjusteBCISSQN`) |
 *
 * `V1_02` (XSD v1.02 de 08/12/2026, NT 009 v1.02) mantém tudo do `V1_01_PRODREST`,
 * passa o atributo `versao` para "1.02" e move `indDest` (obrigatório) de
 * `<IBSCBS>` para `infDPS`, logo após `toma`.
 */
enum LeiauteDps: string
{
    /** Leiaute vigente em produção (XSD v1.01 de 09/02/2026). */
    case V1_01 = '1.01';

    /** Leiaute da produção restrita publicado em 20/10/2026. */
    case V1_01_PRODREST = '1.01-prodrest-20261020';

    /** Leiaute v1.02 (XSD de 08/12/2026, NT 009 v1.02). */
    case V1_02 = '1.02-20261208';

    /**
     * Estrutura do 1.02 (`indDest` em `infDPS`) com `versao="1.01"`: é o que a
     * produção restrita aceitou do ACBr em 27/11/2026 (E1235 pedia `indDest`
     * antes de `serv` já com versao 1.01). Serve para comparar com o 1.02.
     */
    case V1_01_INDDEST_INFDPS = '1.01-inddest-infdps';

    /** Leiaute padrão de cada ambiente, quando o `Config` não força um. */
    public static function padraoDoAmbiente(Ambiente $ambiente): self
    {
        return match ($ambiente) {
            Ambiente::Producao => self::V1_01,
            Ambiente::Homologacao => self::V1_02,
        };
    }

    /** `vAjusteBC` no lugar de `vDedRed`, `finNFSe` em `infDPS`, `cNBS` antes do `xDescServ`. */
    public function isPosRtc20261020(): bool
    {
        return $this === self::V1_01_PRODREST || $this === self::V1_02 || $this === self::V1_01_INDDEST_INFDPS;
    }

    /** `indDest` em `infDPS` (após `toma`) em vez de dentro de `<IBSCBS>`. */
    public function isV1_02(): bool
    {
        return $this === self::V1_02 || $this === self::V1_01_INDDEST_INFDPS;
    }

    /** Valor do atributo `versao` do DPS e do pedido de evento. */
    public function versao(): string
    {
        return $this === self::V1_02 ? '1.02' : '1.01';
    }
}
