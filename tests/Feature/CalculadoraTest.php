<?php

test('home renders the calculator view', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertViewIs('calculadora')
        ->assertSee('Número 1:')
        ->assertSee('Calcular');
});

test('calculates the selected operation', function (string $operation, float $expected) {
    $response = $this->post(route('calculadora.calcular'), [
        'valor1' => 12,
        'valor2' => 3,
        'operacion' => $operation,
    ]);

    $response->assertOk()
        ->assertViewIs('calculadora')
        ->assertViewHas('resultado', $expected);
})->with([
    'addition' => ['sumar', 15.0],
    'subtraction' => ['restar', 9.0],
    'multiplication' => ['multiplicar', 36.0],
    'division' => ['dividir', 4.0],
]);

test('rejects division by zero', function () {
    $response = $this->from(route('calculadora.index'))
        ->post(route('calculadora.calcular'), [
            'valor1' => 12,
            'valor2' => 0,
            'operacion' => 'dividir',
        ]);

    $response->assertRedirect(route('calculadora.index'))
        ->assertSessionHasErrors([
            'valor2' => 'No se puede dividir entre cero',
        ]);
});

test('requires both operands and an operation', function () {
    $response = $this->from(route('calculadora.index'))
        ->post(route('calculadora.calcular'), []);

    $response->assertRedirect(route('calculadora.index'))
        ->assertSessionHasErrors(['valor1', 'valor2', 'operacion']);
});
