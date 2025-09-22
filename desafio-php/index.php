<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caucule aqui!</title>
</head>
<body>
    <form action="processa.php" method="post">
        <label for="valor A">valor A</label>
        <input type="number">
        <br>
        <label for="valor B">valor B</label>
        <input type="number">
        <br>
        <select name="Escolha uma operação" id="select">
            <option value="somar">+</option>
            <option value="subtrair">-</option>
            <option value="multiplicar">*</option>
            <option value="dividir">/</option>
        </select>
        <input type="submit" value="Enviar">
</html>