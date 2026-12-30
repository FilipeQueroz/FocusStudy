<?php
// Ponto de partida de todas as páginas: carrega as funções e prepara a sessão.

date_default_timezone_set('America/Sao_Paulo');

require __DIR__ . '/conexao.php';      // banco(), consultar()
require __DIR__ . '/sessao.php';       // login, redirecionamento e proteção CSRF
require __DIR__ . '/layout.php';       // cabeçalho, rodapé e campos de formulário
require __DIR__ . '/validacao.php';    // regras dos dados enviados
require __DIR__ . '/estatisticas.php'; // horas de estudo e conquistas
