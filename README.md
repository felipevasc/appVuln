# Laboratório GovBR Vulnerável

Ambiente para demonstração rápida de cadeia de ataque em PHP inspirado no Design System Gov.BR.

## Estrutura
- **banco**: MySQL 5.7 com dados iniciais e credenciais fracas (admin / abc123!@# armazenado em MD5).
- **aplicacao**: portal PHP/Apache exibindo notícias-didáticas; inclui cron como root executando `rotina.sh` editável pelo usuário da aplicação.
- **movimento**: servidor SSH simplificado para demonstrar movimentação lateral com usuário `visitante` na porta 2222.

## Subindo o laboratório
```bash
docker compose up --build
```
A aplicação ficará disponível em http://localhost:8080.

## Fluxo sugerido para a apresentação
1. **XSS refletido**: na tela de login informe um usuário inexistente com o payload sugerido na notícia “Alerta sobre XSS refletido”.
2. **Autenticação**: faça login com `admin` / `abc123!@#`.
3. **SQL Injection**: abra a notícia “Plano de ataque SQL Injection” e troque o parâmetro `id` pelo payload informado para revelar dados e gravar webshell.
4. **Execução remota**: acione a webshell para obter shell reverso.
5. **LFI/RFI**: utilize o botão “Ampliar notícia” e substitua o parâmetro `pagina` para incluir arquivos locais ou remotos, seguindo o guia “Dossiê sobre LFI e RFI”.
6. **Escalada via cron**: edite `rotina.sh` dentro do contêiner da aplicação para ganhar root conforme descrito na notícia “Roteiro de escalada e pivoting”.
7. **Movimentação lateral**: leia `/root/.bash_history`, use a chave em `/var/www/html/backup/id_rsa` e conecte no serviço SSH `movimento`.

Cada notícia do portal funciona como write-up com payloads prontos, facilitando a explicação passo a passo.
