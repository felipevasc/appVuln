# appVuln

Ambiente vulnerável para demonstração de pentest com aplicação PHP, banco MySQL e máquina lateral para movimentação.

## Subindo o laboratório

```bash
docker-compose up --build
```

A aplicação estará em http://localhost:8080 com o usuário `admin` e senha `abc123!@#`.

## Componentes

- **aplicação**: portal gov.br fictício com XSS no login, SQL injection nas notícias e LFI na ampliação.
- **banco**: MySQL com dados pré-carregados incluindo writeups em português.
- **lateral**: servidor SSH Ubuntu com usuário `lateral` e senha `lateral123` para mostrar movimento lateral.

## Destaques de exploração

1. Validação em JavaScript facilmente contornável permitindo XSS refletido na tela de login.
2. Parâmetro `id` nas notícias vulnerável a SQL injection que exibe erros completos e permite criação de webshell.
3. Inclusão de arquivo remoto no modal usando o parâmetro `arquivo`, possibilitando executar PHP remoto e ler arquivos locais.
4. Cron executando `/var/www/html/rotina.sh` como root, editável pelo usuário da aplicação para escalar privilégios.
5. Histórico do root contendo conexão SSH pronta para descobrir a máquina lateral exposta na porta 2222.

Cada notícia cadastrada descreve passo a passo para explorar as vulnerabilidades durante a apresentação.
