<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class VerificarAccesoTest extends TestCase
{
    public function verificarAcceso($rol) {
        if ($rol === 'coordinadora') {
            return "Acceso total al módulo";
        } else {
            return "Acceso restringido";
        }
    }

    public function test_acceso_permitido_para_coordinadora()
    {
        $resultado = $this->verificarAcceso('coordinadora');
        $this->assertEquals("Acceso total al módulo", $resultado);
    }

    public function test_acceso_restringido_para_otros_roles()
    {
        $resultado = $this->verificarAcceso('chofer');
        $this->assertEquals("Acceso restringido", $resultado);
    }
}