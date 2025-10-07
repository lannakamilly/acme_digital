# README - Testes Automatizados com Selenium IDE - Lanna Kamilly e Júlia Conconi

## Objetivo

Este documento tem como objetivo apresentar o processo de criação e execução de testes automatizados utilizando o Selenium IDE, aplicados à interface web hospedada localmente no endereço `http://localhost/acme_digital/acme_digital/cadastro.php`.

## Ferramentas Utilizadas

* **XAMPP** (para execução do servidor local)
* **Selenium IDE** (extensão do navegador para automação de testes)
* **Google Chrome** (ou Firefox)
* **Sistema desenvolvido em PHP**

## Etapas do Processo

### 1. Instalação do Selenium IDE

1. Acesse o site oficial: [https://www.selenium.dev/](https://www.selenium.dev/).
2. Clique na seção **Selenium IDE** e selecione **Download**.
3. Escolha a versão correspondente ao seu navegador (Chrome ou Firefox).
4. Instale a extensão normalmente.

### 2. Criação do Projeto de Testes

1. Abra o Selenium IDE pelo ícone do navegador.
2. Selecione **Create a new project**.
3. Nomeie o projeto como **ACME Digital** e clique em **OK**.

### 3. Criação da Suite de Testes

1. Clique em **New Test Suite**.
2. Nomeie a suite como **CRUD**.
3. Confirme clicando em **Add**.

### 4. Criação do Teste de Cadastro

1. Clique em **New Test Case** e nomeie como **Cadastro**.
2. Clique no botão **Record a new test** (ícone vermelho).
3. Informe a URL: `http://localhost/acme_digital/acme_digital/cadastro.php`.
4. Clique em **Start Recording**.

Durante a gravação:

* Preencha os campos do formulário de cadastro.
* Insira dados de exemplo (nome, e-mail, senha, etc.).
* Clique no botão de envio do formulário.

Ao finalizar:

* Clique no botão **Stop** (ícone quadrado branco) para encerrar a gravação.

### 5. Execução do Teste

1. Vá até a aba **Suites**.
2. Arraste o teste **Cadastro** para dentro da suite **CRUD**.
3. Clique no botão **Play Suite** para executar todos os testes da suite.

O Selenium IDE executará automaticamente todas as ações gravadas, simulando o comportamento do usuário no navegador.

### 6. Salvando o Projeto

1. Clique em **File > Save Project**.
2. Salve o arquivo no formato `.side` (exemplo: `acme_digital.side`).

## Considerações Finais

Os testes automatizados com o Selenium IDE permitem validar de forma prática e rápida o comportamento das interfaces do sistema. O processo descrito assegura que funcionalidades como o cadastro de usuários sejam testadas de forma consistente, reduzindo erros manuais e garantindo maior confiabilidade no desenvolvimento.
