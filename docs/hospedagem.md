# Como hospedar o FocusStudy

O FocusStudy precisa de uma hospedagem com PHP e MySQL. O GitHub Pages (`github.io`) não executa PHP. Os passos usam a [InfinityFree](https://www.infinityfree.com/), que é gratuita; em outras hospedagens, os nomes dos menus mudam, mas a ideia é a mesma.

## 1. Crie a conta e o site

Cadastre-se, crie uma conta de hospedagem e escolha um subdomínio gratuito.

## 2. Crie o banco

1. No painel de controle, abra **MySQL Databases** e crie um banco chamado `focusstudy`. O nome completo ganha um prefixo da sua conta.
2. Anote o **servidor** (algo como `sql123.infinityfree.com`, nunca `localhost`), o **usuário**, a **senha** e o **nome completo do banco**.
3. Faça uma cópia de `modelos/bd.sql` e apague as duas primeiras linhas (`CREATE DATABASE` e `USE`), porque o banco já existe.
4. No phpMyAdmin da hospedagem, selecione o banco e importe essa cópia.

## 3. Configure a conexão

1. Copie `FocusStudy/config/conexao.local.exemplo.php` como `FocusStudy/config/conexao.local.php`.
2. Preencha com os dados do passo anterior.

O `.gitignore` impede que esse arquivo, que tem a sua senha, vá para o GitHub.

## 4. Envie os arquivos

Pelo gerenciador de arquivos ou por FTP, envie **o conteúdo** da pasta `FocusStudy/` para dentro de `htdocs`. O `index.php` deve ficar em `htdocs/index.php`. Se já houver um arquivo inicial da hospedagem ali, substitua-o.

## 5. Ative o HTTPS

Ative o certificado SSL gratuito no painel antes de divulgar o endereço. Sem ele, as senhas trafegam sem criptografia.

## 6. Teste

Crie uma conta, cadastre uma matéria com arquivo, salve uma sessão e conclua uma tarefa. Se aparecer "Erro de conexão com o banco de dados", revise o passo 3.
