<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class ControlAccesoRolesTest extends TestCase
{
    public function validarPermisoModulo($rol) {
        if ($rol === 'coordinadora') {
            return "Acceso concedido al panel de control";
        } elseif ($rol === 'chofer') {
            return "Acceso restringido solo a sección asignada";
        } else {
            return "Acceso denegado: rol no autorizado";
        }
    }

    public function test_permite_acceso_total_a_coordinadora()
    {
        $resultado = $this->validarPermisoModulo('coordinadora');
        $this->assertEquals("Acceso concedido al panel de control", $resultado);
    }

    public function test_restringe_acceso_a_chofer()
    {
        $resultado = $this->validarPermisoModulo('chofer');
        $this->assertEquals("Acceso restringido solo a sección asignada", $resultado);
    }

    public function test_niega_acceso_a_rol_desconocido()
    {
        $resultado = $this->validarPermisoModulo('invitado');
        $this->assertEquals("Acceso denegado: rol no autorizado", $resultado);
    }
}