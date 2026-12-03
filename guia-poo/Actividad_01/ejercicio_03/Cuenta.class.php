<?php

class Cuenta
{
    // ATRIBUTOS DE LA CLASE
    private $numeroCuenta;
    private $nombreTitular;
    private $saldo;
    private $tipoCuenta;

    // CONSTRUCTOR PARA INICIALIZAR LA CUENTA
    public function __construct($numeroCuenta, $nombreTitular, $saldo, $tipoCuenta)
    {
        $this->numeroCuenta = $numeroCuenta;
        $this->nombreTitular = $nombreTitular;
        $this->saldo = $saldo;
        $this->tipoCuenta = $tipoCuenta;
    }

    // METODO PARA INGRESAR DINERO A LA CUENTA
    public function ingresarDinero($monto)
    {
        if ($monto > 0) {
            $this->saldo += $monto;
            return "Ingreso exitoso de $" . number_format($monto, 2) . " a la cuenta " . $this->numeroCuenta . ". Nuevo saldo: $" . number_format($this->saldo, 2);
        } else {
            return "Error: El monto a ingresar debe ser mayor a 0.";
        }
    }

    // METODO PARA RETIRAR DINERO DE LA CUENTA
    public function retirarDinero($monto)
    {
        if ($monto > 0 && $monto <= $this->saldo) {
            $this->saldo -= $monto;
            return "Retiro exitoso de $" . number_format($monto, 2) . " de la cuenta " . $this->numeroCuenta . ". Nuevo saldo: $" . number_format($this->saldo, 2);
        } else {
            return "Error: Saldo insuficiente o monto inválido para retirar.";
        }
    }

    // METODO PARA PAGAR UNA FACTURA
    public function pagarFactura($nombreFactura, $monto)
    {
        if ($monto > 0 && $monto <= $this->saldo) {
            $this->saldo -= $monto;
            return "Pago de factura (" . $nombreFactura . ") por $" . number_format($monto, 2) . " realizado desde la cuenta " . $this->numeroCuenta . ". Nuevo saldo: $" . number_format($this->saldo, 2);
        } else {
            return "Error: Saldo insuficiente o monto inválido para pagar la factura.";
        }
    }

    // METODO PARA TRANSFERIR SALDO A OTRO OBJETO CUENTA
    public function transferirSaldo($cuentaDestino, $monto)
    {
        if ($this->numeroCuenta == $cuentaDestino->getNumeroCuenta()) {
            return "Error: No puedes transferir dinero a la misma cuenta de origen.";
        }

        if ($monto > 0 && $monto <= $this->saldo) {
            $this->saldo -= $monto;
            $cuentaDestino->ingresarDinero($monto);
            return "Transferencia de $" . number_format($monto, 2) . " desde " . $this->nombreTitular . " hacia " . $cuentaDestino->getNombreTitular() . " realizada con éxito.";
        } else {
            return "Error: Saldo insuficiente o monto inválido para transferir.";
        }
    }

    // METODOS GETTERS PARA MOSTRAR LA INFORMACION
    public function getNumeroCuenta()
    {
        return $this->numeroCuenta;
    }

    public function getNombreTitular()
    {
        return $this->nombreTitular;
    }

    public function getSaldo()
    {
        return $this->saldo;
    }

    public function getTipoCuenta()
    {
        return $this->tipoCuenta;
    }
}
