<?php include('layouts/header.php'); ?>

<?php

$data_nascimento = $_POST['data_nascimento'];
$signos = simplexml_load_file("signos.xml");

// transforma data do usuário
$data_usuario = date("m-d", strtotime($data_nascimento));

$signo_encontrado = null;

foreach ($signos->signo as $signo) {

    $inicio = DateTime::createFromFormat('d/m', $signo->dataInicio)->format('m-d');
    $fim = DateTime::createFromFormat('d/m', $signo->dataFim)->format('m-d');

    if ($inicio > $fim) {
        if ($data_usuario >= $inicio || $data_usuario <= $fim) {
            $signo_encontrado = $signo;
            break;
        }
    } else {
        if ($data_usuario >= $inicio && $data_usuario <= $fim) {
            $signo_encontrado = $signo;
            break;
        }
    }
}
?>

<div class="content-wrapper result-box">

    <?php if ($signo_encontrado): ?>
        <h1>✨ <?= $signo_encontrado->signoNome ?> ✨</h1>
        <p><?= $signo_encontrado->descricao ?></p>
    <?php else: ?>
        <p>⚠️ Signo não encontrado.</p>
    <?php endif; ?>

    <a href="index.php" class="btn btn-primary mt-4">🔙 Voltar</a>

</div>

</body>
</html>