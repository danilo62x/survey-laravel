<?php

namespace App\Support;

/**
 * Autenticação fictícia (espelha survey/react stores/auth.ts).
 *
 * Qualquer e-mail/senha não vazios entram. A conta sugerida na tela de login
 * é pesquisa@sondagem.com / demo123.
 */
class MockUsers
{
    public const DEMO_EMAIL = 'pesquisa@sondagem.com';

    public const DEMO_PASSWORD = 'demo123';

    /**
     * @return array{id:int,name:string,email:string,role:string,organization:string}|null
     */
    public function authenticate(string $email, string $password): ?array
    {
        if ($email === '' || $password === '') {
            return null;
        }

        $isDemo = $email === self::DEMO_EMAIL;
        $handle = explode('@', $email)[0] ?: 'Pesquisa';
        $raw = (string) preg_replace('/[._-]/', ' ', $handle) ?: 'Pesquisa';
        $name = $isDemo ? 'Helena Prado' : mb_strtoupper(mb_substr($raw, 0, 1)).mb_substr($raw, 1);

        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Coordenadora de pesquisa',
            'organization' => 'Sondagem',
        ];
    }

    /** @return array<string,mixed> */
    public function register(string $name, string $email): array
    {
        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Analista de pesquisa',
            'organization' => '',
        ];
    }
}
