<?php include('layouts/header.php'); ?>

<div class="content-wrapper">
    
    <h1 class="title">🔮 Além dos Signos</h1>
    <p class="subtitle">Descubra o que o universo revela sobre você</p>

    <form method="POST" action="show_zodiac_sign.php">
        <input type="date" name="data_nascimento" required class="form-control mt-3">

        <button type="submit" class="btn btn-primary mt-4 w-100">
            ✨ Descobrir meu signo
        </button>
    </form>

    <footer class="mt-4">
        <small style="color:#666;">Projeto acadêmico • Milena Amaral</small>
    </footer>

</div>

</body>
</html>