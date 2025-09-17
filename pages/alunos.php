    <?php
    // =============================
    // Etapa 1: Nome do aluno, idade, nota.
    // =============================
    $alunos = [
        [
            'nome' => 'João',
            'idade' => 20,
            'nota' => 8.5
        ],
        [
            'nome' => 'Maria',
            'idade' => 22,
            'nota' => 9.0
        ],
        [
            'nome' => 'Pedro',
            'idade' => 21,
            'nota' => 7.5
        ]
    ];
    $mensagem = '<div class="etapa"><h2>1) Array Inicial</h2>';
    $mensagem .= "<ul>";


    $i = 0;
    while ($i < count($alunos)) {
        $mensagem .= "<li style='margin-bottom:10px;'>";
        $mensagem .= "Nome: " . $alunos[$i]['nome'] . "<br>";
        $mensagem .= "Idade: " . $alunos[$i]['idade'] . "<br>";
        $mensagem .= "Nota: " . number_format($alunos[$i]['nota'], 2, ',', '.') . "<br>";
        $mensagem .= "</li>";
        $i++;
    }
    $mensagem .= "</ul></div>";

    // =============================
    // Etapa 2: Adicione 10 produtos e exiba as informações formatadas na tela.
    // =============================
    array_push($alunos, 
        [
            'nome' => 'André',
            'idade' => 20,
            'nota' => 8.5
        ],
        [
        'nome' => 'Adolfo',
            'idade' => 20,
            'nota' => 6.5
        ],
        [
        'nome' => 'Kleber',
            'idade' => 20,
            'nota' => 5.0
        ],
        [
            'nome' => 'Adolfo',
            'idade' => 20,
            'nota' => 6.5
        ],
        [
            'nome' => 'Tania',
            'idade' => 20,
                'nota' => 4.5
        ],
        [
            'nome' => 'Murilo',
            'idade' => 20,
            'nota' => 6.5
        ],
        [
            'nome' => 'José',
            'idade' => 20,
            'nota' => 7.5
        ],
    );

    $mensagem .= '<div class="etapa"><h2>2) Adicionados 10 produtos na tela.</h2>';
    $mensagem .= "<ul>";


    $i = 0;
    while ($i < count($alunos)) {
        $mensagem .= "<li style='margin-bottom:10px;'>";
        $mensagem .= "Nome: " . $alunos[$i]['nome'] . "<br>";
        $mensagem .= "Idade: " . $alunos[$i]['idade'] . "<br>";
        $mensagem .= "Nota: " . number_format($alunos[$i]['nota'], 2, ',', '.') . "<br>";
        $mensagem .= "</li>";
        $i++;
    }
    $mensagem .= "</ul></div>";

    // =============================
    // Etapa 3: Calcule e exiba a média das notas de todos os alunos
    // =============================

    $somaNotas = 0;
    $mediaNotas = 0;
    foreach ($alunos as $aluno) {
        $somaNotas += $aluno['nota'];
        $mediaNotas = $somaNotas / count($alunos);
    }
    $mensagem .= '<div class="etapa"><h2>3) Média das Notas</h2>';
    $mensagem .= "A média das notas é: " . number_format($mediaNotas, 2, ',', '.') . "</div>";

    echo $mensagem;