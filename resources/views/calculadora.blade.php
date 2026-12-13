<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora - laravel 12</title>
</head>
<body>
    <h2>Calculadora - Laravel 12</h2>
    <form action="{{ route('calculadora.calcular') }}" method="POST">
        @csrf

        <div>
            <label for="valor1">Número 1:</label>
            <input type="number" name="valor1" id="valor1" required 
            step="any" value="{{old('valor1')}}" required>
            @error('valor1')
                <div style="color: red;">{{$message}}</div>
            @enderror
        </div>

        <br>
        
        <div>
            <label for="valor2">Número 2:</label>
            <input type="number" name="valor2" id="valor2" required 
            step="any" value="{{old('valor2')}}" required>
            @error('valor2')
                <div style="color: red;">{{$message}}</div>
            @enderror
        </div>

        <br>

        <div>
            <label for="operacion">Operación:</label>
            <select name="operacion" id="operacion" required>
                <option value="">Seleccionar operación</option>
                <option value="sumar">Sumar</option>
                <option value="restar">Restar</option>
                <option value="multiplicar">Multiplicar</option>
                <option value="dividir">Dividir</option>
            </select>
            @error('operacion')
                <div style="color: red;">{{$message}}</div>
            @enderror
        </div>

        <br>
        <button type="submit">Calcular</button>
    </form>
    @isset($resultado)
        <h3>Resultado: {{$resultado}}</h3>
    @endisset
</body>
</html>