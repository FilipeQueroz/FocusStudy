<p align="center"><img src="docs/logo.svg" width="112" alt="Logo do FocusStudy"></p>

<h1 align="center">FocusStudy</h1>

<p align="center"><b>Organize seus estudos, cronometre cada sessão e acompanhe sua meta.</b><br>
Sistema web em PHP e MySQL, com tarefas, anotações e conquistas.</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white" alt="PHP 7.4 ou superior">
  <img src="https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white" alt="MySQL ou MariaDB">
  <img src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white" alt="Bootstrap 5.3">
  <img src="https://img.shields.io/badge/JavaScript-puro-F7DF1E?logo=javascript&logoColor=black" alt="JavaScript puro">
</p>

<p align="center"><b>Português</b> · <a href="readme/README.en.md">English</a></p>

<p align="center"><a href="#recursos">Recursos</a> · <a href="#veja-funcionando">Veja funcionando</a> · <a href="#conquistas">Conquistas</a> · <a href="#como-executar">Como executar</a> · <a href="#problemas-comuns">Problemas comuns</a> · <a href="readme/README.md">Documentação</a></p>

<p align="center"><img src="docs/previa/hero.png" alt="Painel do FocusStudy com total de horas, matérias estudadas, meta e barra de progresso"></p>

## Sobre o projeto

O FocusStudy reúne em um só lugar o que costuma ficar espalhado em cadernos, planilhas e aplicativos: as matérias, o tempo dedicado a cada uma, as tarefas e o que foi visto em cada sessão. Cada pessoa tem a própria conta e vê apenas os seus dados.

Foi desenvolvido como projeto acadêmico, com PHP e MySQL e sem framework de back-end, para praticar cadastro, consulta, alteração e exclusão de dados, sessões de usuário e modelagem de banco de dados.

## Recursos

<table>
  <tr>
    <td width="50%" valign="top"><img src="docs/previa/painel.png" alt="Painel com o total de horas, as horas da semana e o progresso da meta semanal"><br><b>Painel e meta semanal</b><br>Total de horas, matérias estudadas e o quanto falta para a meta desta semana.</td>
    <td width="50%" valign="top"><img src="docs/previa/cronometro.png" alt="Cronômetro em andamento, marcando 24:37"><br><b>Cronômetro de estudo</b><br>Inicie, pause e finalize a sessão, com uma anotação do que foi estudado.</td>
  </tr>
  <tr>
    <td width="50%" valign="top"><img src="docs/previa/tarefas.png" alt="Lista de tarefas com prioridades alta, média e baixa"><br><b>Tarefas</b><br>Prioridade e prazo por matéria. Conclua com um clique, edite ou reabra quando precisar.</td>
    <td width="50%" valign="top"><img src="docs/previa/materias.png" alt="Lista de matérias com as anotações das sessões abertas"><br><b>Matérias e anotações</b><br>Horas, arquivo de apoio (PDF ou imagem) e o histórico de sessões, com anotações, de cada matéria.</td>
  </tr>
  <tr>
    <td width="50%" valign="top"><img src="docs/previa/conquistas.png" alt="Conquistas, com 3 de 6 desbloqueadas"><br><b>Conquistas</b><br>Seis conquistas desbloqueadas automaticamente conforme você estuda.</td>
    <td width="50%" valign="top"><img src="docs/previa/celular.png" alt="Painel e lista de matérias em telas de celular"><br><b>Também no celular</b><br>Todas as telas se adaptam, e a tabela de matérias vira uma lista de cartões.</td>
  </tr>
  <tr>
    <td width="50%" valign="top"><img src="docs/previa/graficos.png" alt="Gráficos de horas por semana e por matéria"><br><b>Gráficos de horas</b><br>As últimas 8 semanas comparadas com a meta e o total de cada matéria.</td>
    <td width="50%" valign="top"><img src="docs/previa/editar.png" alt="Formulário de edição de uma matéria"><br><b>Edição</b><br>Corrija nome, horas e arquivo de uma matéria, ou qualquer dado de uma tarefa ou sessão.</td>
  </tr>
</table>

- **Conta:** cadastro, login por sessão e edição de nome, e-mail e senha.
- **Matérias:** podem começar com as horas que você já estudou e ter um arquivo PDF, JPG ou PNG de até 10 MB. Podem ser editadas, e a exclusão pede confirmação.
- **Horas:** o total soma as horas informadas no cadastro das matérias e as sessões cronometradas.
- **Meta semanal:** conta as sessões cronometradas de segunda a domingo e recomeça a cada semana.
- **Tarefas:** ficam ordenadas pelo prazo e, quando concluídas, vão para uma lista separada, de onde podem ser reabertas ou excluídas.
- **Sessões:** cada uma pode ser corrigida ou excluída depois, e as horas são recalculadas.

## Como funciona

1. **Crie sua conta** e entre no sistema.
2. **Cadastre suas matérias**, com as horas já estudadas e um arquivo de apoio, se quiser.
3. **Defina sua meta** de horas por semana no painel.
4. **Inicie o cronômetro**, escolhendo a matéria. Ao finalizar, anote o que estudou.
5. **Acompanhe o progresso** da meta, as tarefas pendentes e as conquistas.

## Veja funcionando

Uma sessão de estudo do início ao fim, com o tempo acelerado:

<p align="center"><img src="docs/previa/demo.gif" alt="Animação: iniciar o cronômetro, finalizar a sessão, escrever uma anotação, salvar e abrir a lista de matérias"></p>

## Conquistas

| Conquista | Como desbloquear |
| --- | --- |
| 🏆 Primeira Sessão | Registrar a primeira sessão de estudo |
| 🏆 5 Horas Estudadas | Acumular 5 horas |
| 🏆 20 Horas Estudadas | Acumular 20 horas |
| 🏆 Tarefa Concluída | Concluir a primeira tarefa |
| 🏆 Anotador | Salvar 5 sessões com anotação |
| 🏆 Meta Atingida | Atingir a meta semanal de horas |

As conquistas obtidas aparecem em **Configurações**, com a data em que foram desbloqueadas.

## Tecnologias

| Camada | Tecnologia | Uso |
| --- | --- | --- |
| Back-end | PHP 7.4 ou superior | Páginas, sessões e regras das conquistas |
| Banco de dados | MySQL ou MariaDB | Usuários, matérias, sessões, tarefas e conquistas |
| Interface | Bootstrap 5.3 | Layout responsivo e componentes |
| Interação | JavaScript puro | Cronômetro e exibição das anotações |

## Como executar

**Você precisa de:** [Git](https://git-scm.com/), internet para carregar o Bootstrap e o [XAMPP](https://www.apachefriends.org/), que já inclui PHP e banco de dados. Outro servidor com PHP (extensões `mysqli` e `fileinfo`) e MySQL também serve.

1. Clone o repositório dentro da pasta `htdocs` do XAMPP:

   ```bash
   git clone https://github.com/FilipeQueroz/FocusStudy.git
   ```

2. Inicie o **Apache** e o **MySQL** no painel do XAMPP.
3. No phpMyAdmin (<http://localhost/phpmyadmin>), abra **Importar** e selecione `modelos/bd.sql`. O script cria o banco, as tabelas e as conquistas.
4. Se o seu MySQL não usa `root` sem senha, ajuste as credenciais em `FocusStudy/config/conexao.php`.
5. Acesse <http://localhost/FocusStudy/FocusStudy/> e crie uma conta.

Para colocar o sistema na internet, siga o guia [Como hospedar](docs/hospedagem.md).

## Banco de dados

```mermaid
erDiagram
    usuarios ||--o{ materias : "cadastra"
    usuarios ||--o{ sessoes_estudo : "registra"
    materias ||--o{ sessoes_estudo : "recebe"
    materias ||--o{ tarefas : "possui"
    materias ||--o{ anotacoes : "possui"
    usuarios ||--o{ usuario_conquistas : "obtém"
    conquistas ||--o{ usuario_conquistas : "é obtida em"
```

O script está em [`modelos/bd.sql`](modelos/bd.sql), e os modelos conceitual e lógico, feitos no brModelo, estão na mesma pasta. A tabela `anotacoes` faz parte do modelo, mas a aplicação ainda não a usa: as anotações ficam em `sessoes_estudo`.

## Segurança

- As senhas são guardadas com hash (`password_hash`), nunca em texto puro.
- As consultas com dados do usuário usam comandos preparados, contra injeção de SQL.
- Os textos digitados são tratados antes de aparecer na página, contra a execução de código HTML.
- O tipo dos arquivos enviados é verificado pelo conteúdo, e eles são salvos com nomes aleatórios. Só o dono da matéria, com login, consegue abri-los.
- As ações que alteram dados da conta exigem um código secreto da sessão, contra CSRF (ações disparadas por outro site).
- O login é bloqueado por 15 minutos após 5 senhas erradas, e a mensagem de erro não revela quais e-mails têm conta.
- Fora do `localhost`, o site direciona o acesso para HTTPS.

> [!WARNING]
> A configuração padrão é para uso local. Antes de publicar na internet, use um usuário com senha no MySQL, um servidor que aceite `.htaccess` e HTTPS.

## Problemas comuns

<details>
<summary><b>Aparece um erro de conexão com o banco</b></summary>

Confira se o MySQL está iniciado no XAMPP, se `modelos/bd.sql` foi importado e se o usuário e a senha em `FocusStudy/config/conexao.php` estão corretos.
</details>

<details>
<summary><b>A página não é encontrada (erro 404)</b></summary>

O endereço segue o nome da pasta em `htdocs`. Se ela se chama `FocusStudy`, use `http://localhost/FocusStudy/FocusStudy/`: a primeira parte é o repositório, e a segunda, a aplicação.
</details>

<details>
<summary><b>A página abre sem cores nem formatação</b></summary>

O Bootstrap é carregado da internet. Verifique a conexão e recarregue a página.
</details>

<details>
<summary><b>O arquivo da matéria não foi salvo</b></summary>

São aceitos apenas PDF, JPG, JPEG e PNG de até 10 MB. Se a tela mostrar um limite menor, ele vem do PHP: aumente `upload_max_filesize` e `post_max_size` no `php.ini` e reinicie o Apache. O servidor também precisa de permissão de escrita em `FocusStudy/uploads/`.
</details>

## Documentação

- [Documentação em português](readme/README.md): estrutura de pastas, tabelas do banco e mais telas.
- [Documentation in English](readme/README.en.md)

## Autores

- Filipe Mandelli Queroz
- Heitor Francisco Silva Vieira

<sub>Projeto acadêmico. As imagens usam dados de exemplo.</sub>
