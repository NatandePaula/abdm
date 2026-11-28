<?php

namespace Abdm\Infraestrutura;

final class Criptografia
{
    /**
     * Criptografa o dado com a cifra configurada na aplicação.
     */
    public static function criptografar($dados)
    {
        if ($dados === null || $dados === '') return null;

        $ivLength = openssl_cipher_iv_length(ENCRYPTION_METHOD);
        $iv = openssl_random_pseudo_bytes($ivLength);

        $encrypted = openssl_encrypt($dados, ENCRYPTION_METHOD, ENCRYPTION_KEY, 0, $iv);

        // Armazena o vetor de inicialização (IV) junto ao texto cifrado para a leitura.
        return base64_encode($encrypted . '::' . $iv);
    }

    /**
     * Descriptografa dados no formato produzido por criptografar().
     */
    public static function descriptografar($dadosCriptografados)
    {
        if (empty($dadosCriptografados)) return 'Não informado';

        // Decodifica a entrada em modo estrito para identificar o formato armazenado.
        $decoded = base64_decode($dadosCriptografados, true);
        if ($decoded === false || strpos($decoded, '::') === false) {
            return $dadosCriptografados; // Preserva a leitura de dados legados em texto simples.
        }

        $parts = explode('::', $decoded, 2);
        if (count($parts) !== 2) {

            return 'Formato de criptografia inválido';
        }
        list($encrypted, $iv) = $parts;

        // Confere o comprimento do IV exigido pela cifra configurada.
        $expectedIvLength = openssl_cipher_iv_length(ENCRYPTION_METHOD);
        if (strlen($iv) !== $expectedIvLength) {
            return 'IV de criptografia com tamanho incorreto';
        }

        $decrypted = openssl_decrypt($encrypted, ENCRYPTION_METHOD, ENCRYPTION_KEY, 0, $iv);

        return $decrypted !== false ? $decrypted : 'Erro de descriptografia';
    }
}
