<?php

namespace Tests\Feature;

use Tests\TestCase;

class EnLigneTest extends TestCase
{
    public function test_les_essais_sur_un_compte_sont_limites_meme_depuis_plusieurs_appareils(): void
    {
        $email = $this->gerant()->email;
        for ($i = 1; $i <= 30; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => "10.0.0.{$i}"])
                ->postJson('/api/connexion', ['email' => $email, 'password' => 'faux'])->assertUnprocessable();
        }
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.99'])
            ->postJson('/api/connexion', ['email' => $email, 'password' => 'password'])->assertTooManyRequests();
    }

    public function test_sans_hebergeur_l_en_tete_de_proxy_est_ignore(): void
    {
        $this->get('/connexion', ['X-Forwarded-Proto' => 'https'])->assertOk()->assertDontSee('https://localhost');
    }
}
