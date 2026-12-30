<p align="center"><img src="../docs/logo.svg" width="88" alt="Logo do FocusStudy"></p>

<h1 align="center">FocusStudy</h1>

<p align="center"><b>Português</b> · <a href="README.en.md">English</a> · <a href="../README.md">Página inicial</a></p>

Sistema web para gerenciar e acompanhar estudos pessoais: organize matérias, cronometre sessões de estudo, controle tarefas, defina uma meta semanal de horas e desbloqueie conquistas.

Projeto acadêmico desenvolvido em PHP e MySQL.

## Funcionalidades

- **Contas de usuário:** cadastro, login por sessão, senhas com hash e edição de nome, e-mail e senha.
- **Matérias:** cadastro com horas já estudadas e um arquivo opcional (PDF, JPG ou PNG, de até 10 MB), listagem, edição e exclusão com confirmação.
- **Sessões de estudo:** cronômetro com pausa no dashboard e anotação opcional ao salvar. Podem ser editadas ou excluídas depois.
- **Tarefas:** vinculadas a uma matéria, com prioridade (baixa, média ou alta) e prazo. Podem ser editadas, concluídas, reabertas e excluídas.
- **Meta semanal:** barra de progresso com as sessões cronometradas de segunda a domingo.
- **Gráficos:** horas das últimas 8 semanas e total por matéria.
- **Conquistas:** desbloqueadas automaticamente conforme o uso.

| Conquista | Como desbloquear |
| --- | --- |
| Primeira Sessão | Registrar a primeira sessão de estudo |
| 5 Horas Estudadas | Acumular 5 horas |
| 20 Horas Estudadas | Acumular 20 horas |
| Tarefa Concluída | Concluir a primeira tarefa |
| Anotador | Salvar 5 sessões com anotação |
| Meta Atingida | Atingir a meta semanal de horas |

## Telas

Imagens com dados de exemplo.

**Dashboard:** horas, meta semanal, cronômetro, tarefas e gráficos.

![Dashboard com total de horas, horas da semana e progresso da meta semanal](../docs/telas/dashboard.png)

**Matérias:** horas, arquivo e anotações das sessões.

![Lista de matérias com as sessões de uma delas abertas e os botões de editar](../docs/telas/materias.png)

**Configurações e conquistas**

![Dados da conta e conquistas desbloqueadas](../docs/telas/configuracoes.png)

**Login**

![Tela de login](../docs/telas/login.png)

## Tecnologias

- PHP 7.4 ou superior, com as extensões `mysqli` e `fileinfo`
- MySQL ou MariaDB
- Bootstrap 5.3 (via CDN, requer internet)
- JavaScript puro

## Como executar

Exemplo com o [XAMPP](https://www.apachefriends.org/); qualquer servidor com PHP e MySQL serve.

1. Clone o repositório dentro da pasta `htdocs` do XAMPP:

   ```bash
   git clone https://github.com/FilipeQueroz/FocusStudy.git
   ```

2. Inicie o **Apache** e o **MySQL** no painel do XAMPP.
3. No phpMyAdmin (<http://localhost/phpmyadmin>), abra **Importar** e selecione `modelos/bd.sql`. O script cria o banco `focusstudy`, as tabelas e as conquistas.
4. Se o seu MySQL não usa `root` sem senha, ajuste as credenciais em `FocusStudy/config/conexao.php`.
5. Acesse <http://localhost/FocusStudy/FocusStudy/> e crie uma conta.

O servidor precisa de permissão de escrita em `FocusStudy/uploads/` para receber os arquivos das matérias.

## Estrutura

```text
.
├── FocusStudy/          # Aplicação PHP
│   ├── config/          # Banco, sessão, segurança e regras das conquistas
│   ├── css/             # Ajustes de estilo, principalmente para celular
│   ├── dashboard/       # Painel, meta e sessões de estudo
│   ├── js/              # JavaScript do cronômetro, das anotações e do HTTPS
│   ├── login/           # Login, autenticação e logout
│   ├── materias/        # Cadastro, listagem, edição e exclusão de matérias
│   ├── sessoes/         # Edição e exclusão de sessões de estudo
│   ├── tarefas/         # Criação, edição, conclusão e exclusão de tarefas
│   ├── uploads/         # Arquivos enviados pelos usuários
│   ├── usuarios/        # Cadastro, configurações e conquistas
│   └── index.php        # Entrada (redireciona para o login)
├── docs/
│   ├── hospedagem.md    # Como colocar o sistema na internet
│   ├── logo.svg         # Logo do projeto
│   ├── previa/          # Imagens e animação da página inicial
│   └── telas/           # Imagens desta documentação
├── modelos/
│   ├── bd.sql           # Script do banco de dados
│   ├── Conceitual_1.brM3  # Modelo conceitual (brModelo)
│   ├── Lógico_1.brM3    # Modelo lógico (brModelo)
│   └── Descrição.docx   # Descrição do projeto
├── readme/              # Documentação em português e em inglês
├── README.md            # Página inicial do repositório
└── Nomes.txt            # Autores
```

## Banco de dados

| Tabela | Conteúdo |
| --- | --- |
| `usuarios` | Contas e meta semanal de horas |
| `materias` | Matérias de cada usuário |
| `sessoes_estudo` | Duração, data e anotação de cada sessão |
| `tarefas` | Tarefas de cada matéria |
| `anotacoes` | Prevista no modelo, ainda não usada pela aplicação |
| `conquistas` | Conquistas disponíveis |
| `usuario_conquistas` | Conquistas obtidas por cada usuário (N:N) |
| `tentativas_login` | Logins recentes com senha errada, para limitar as tentativas |

## Autores

- Filipe Mandelli Queroz
- Heitor Francisco Silva Vieira
