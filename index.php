<?php
for ($i = 1; $i <=5; $i++){
    print "Usuatio $i: <input type='text' name= 'usuario$i'> <br>";
}
$informatica = ['Placa Mãe', 'Memória','Processador','Fonte','SSD','Monitor','Teclado','Mouse','HD'];
foreach ($informatica as $i){
    print 'informatica:'. $i. '<br>';
}
$alunos = [ 
    'jaison' => 7,
    'sergio' => 8,
    'armando' => 7,
    'tania' => 8,
    'sergio eduardo' => 9,
    'pedro' => 6,
    'leona' => 7
    ];

    foreach ($alunos as $nome => $nota){
        print 'nome:'. $nome.' - nota:'. $nota.' <br>';
    }