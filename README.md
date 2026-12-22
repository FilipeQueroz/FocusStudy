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

<p align="center"><a href="#recursos">Recursos</a> · <a href="#veja-funcionando">Veja funcionando</a> · <a href="#como-executar">Como executar</a> · <a href="readme/README.md">Documentação completa</a></p>

<p align="center"><img src="docs/previa/hero.png" alt="Painel do FocusStudy com total de horas, matérias estudadas, meta e barra de progresso"></p>

## Recursos

<table>
  <tr>
    <td width="50%" valign="top"><img src="docs/previa/painel.png" alt="Painel com 17h 35min estudadas e 73% da meta"><br><b>Painel e meta</b><br>Total de horas, matérias estudadas e o progresso da sua meta em uma só tela.</td>
    <td width="50%" valign="top"><img src="docs/previa/cronometro.png" alt="Cronômetro em andamento, marcando 24:37"><br><b>Cronômetro de estudo</b><br>Inicie, pause e finalize a sessão, com uma anotação do que foi estudado.</td>
  </tr>
  <tr>
    <td width="50%" valign="top"><img src="docs/previa/tarefas.png" alt="Lista de tarefas com prioridades alta, média e baixa"><br><b>Tarefas</b><br>Prioridade e prazo por matéria, concluídas com um clique.</td>
    <td width="50%" valign="top"><img src="docs/previa/materias.png" alt="Lista de matérias com as anotações das sessões abertas"><br><b>Matérias e anotações</b><br>Horas, arquivo de apoio (PDF ou imagem) e o histórico de anotações de cada matéria.</td>
  </tr>
  <tr>
    <td width="50%" valign="top"><img src="docs/previa/conquistas.png" alt="Conquistas, com 3 de 6 desbloqueadas"><br><b>Conquistas</b><br>Seis conquistas desbloqueadas automaticamente conforme você estuda.</td>
    <td width="50%" valign="top"><img src="docs/previa/celular.png" alt="Painel, cronômetro e tarefas em telas de celular"><br><b>Também no celular</b><br>O painel se adapta a telas pequenas.</td>
  </tr>
</table>

## Veja funcionando

Uma sessão de estudo do início ao fim, com o tempo acelerado:

<p align="center"><img src="docs/previa/demo.gif" alt="Animação: iniciar o cronômetro, finalizar a sessão, escrever uma anotação, salvar e abrir a lista de matérias"></p>

## Como executar

1. Clone o repositório dentro da pasta `htdocs` do [XAMPP](https://www.apachefriends.org/):

   ```bash
   git clone https://github.com/FilipeQueroz/FocusStudy.git
   ```

2. Inicie o **Apache** e o **MySQL** e importe `modelos/bd.sql` no phpMyAdmin.
3. Acesse <http://localhost/FocusStudy/FocusStudy/> e crie uma conta.

Requisitos, configuração do banco e estrutura do projeto estão na [documentação completa](readme/README.md).

## Autores

- Filipe Mandelli Queroz
- Heitor Francisco Silva Vieira

<sub>Projeto acadêmico. As imagens usam dados de exemplo.</sub>
