<?php

$pessoas = [
    [
        'id'=>'1',
        'nome'=>'bryan',
        'idade'=>'17',
        'trabalho'=>'assistente técnico',
        'salario'=>'670,00'
    ],
    [
        'id'=>'2',
        'nome'=>'melina',
        'idade'=>'19',
        'trabalho'=>'cabeleleira',
        'salario'=>'69,50'
    ],
    [
        'id'=>'3',
        'nome'=>'jonas',
        'idade'=>'21',
        'trabalho'=>'animador',
        'salario'=>'0,50'
    ],
    [
        'id'=>'4',
        'nome'=>'samuel',
        'idade'=>'27',
        'trabalho'=>'sorveteiro',
        'salario'=>'25,50'
    ],
    [
        'id'=>'5',
        'nome'=>'pedro',
        'idade'=>'17',
        'trabalho'=>'programador',
        'salario'=>'6.700,00'
    ],
    [
        'id'=>'6',
        'nome'=>'dave',
        'idade'=>'19',
        'trabalho'=>'catador de lixo',
        'salario'=>'0,50'
    ],
    [
        'id'=>'7',
        'nome'=>'iago',
        'idade'=>'17',
        'trabalho'=>'mecânico',
        'salario'=>'67,69'
    ],
    [
        'id'=>'8',
        'nome'=>'lulu',
        'idade'=>'17',
        'trabalho'=>'catadora de lixo',
        'salario'=>'0,50'
    ],
    [
        'id'=>'9',
        'nome'=>'miguel',
        'idade'=>'17',
        'trabalho'=>'matador de aluguel',
        'salario'=>'6.700,00'
    ],
    ];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <table>
        <tr>
            <th>id</th>
            <th>nome</th>
            <th>idade</th>
            <th>trabalho</th>
            <th>salario</th>
        </tr>
        <?php foreach($pessoas as $pessoa):?>
            <tr>
            <td>
                <?php echo $pessoa ['id'] ?>
            </td>
            <td>
                <?php echo $pessoa ['nome']?>
            </td>
            <td>
                <?php echo $pessoa ['idade']?>
            </td>
            <td>
                <?php echo $pessoa ['trabalho']?>
            </td>
            <td>
                <?php echo $pessoa ['salario ']?>
            </td>
        </tr>
            <?php endforeach?>
    </table>
</body>
</html>