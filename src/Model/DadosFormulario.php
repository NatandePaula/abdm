<?php

namespace Abdm\Model;

final class DadosFormulario
{
    /**
     * Retorna null para entradas nulas ou vazias e apara os espaços das demais.
     */
    public static function limparDados($dado)
    {
        return ($dado !== '' && $dado !== null) ? trim($dado) : null;
    }
}
