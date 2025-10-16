CREATE DATABASE IF NOT EXISTS portal;
USE portal;
CREATE TABLE IF NOT EXISTS usuarios(id INT AUTO_INCREMENT PRIMARY KEY,usuario VARCHAR(50),senha VARCHAR(255));
INSERT INTO usuarios(usuario,senha) VALUES('admin',MD5('abc123!@#'));
CREATE TABLE IF NOT EXISTS noticias(id INT AUTO_INCREMENT PRIMARY KEY,titulo VARCHAR(120),resumo TEXT,texto TEXT,pagina VARCHAR(120));
INSERT INTO noticias(titulo,resumo,texto,pagina) VALUES
('Alerta sobre XSS refletido','Resumo com técnicas de injeção no alerta do login.','1. Abra o portal e informe um usuário inexistente.\n2. Utilize o payload descrito para acionar o alerta.\n3. Capture sessão com document.cookie.','paginas/xss.php'),
('Plano de ataque SQL Injection','Resumo com foco na falha de consulta no parâmetro id.','1. Clique em Abrir notícia e altere o id na URL.\n2. Use union select para extrair credenciais.\n3. Grave webshell via into outfile e rode comandos.','paginas/sqli.php'),
('Dossiê sobre LFI e RFI','Resumo descrevendo o include vulnerável do modal.','1. Ative o botão Ampliar notícia e observe o parâmetro pagina.\n2. Aponte para arquivos locais sensíveis.\n3. Carregue um payload remoto com PHP para execução direta.','paginas/lfi.php'),
('Roteiro de escalada e pivoting','Resumo que ensina a elevar privilégios e descobrir a terceira máquina.','1. Após obter shell, liste rotina.sh e adicione código malicioso.\n2. Use o cron para executar como root e leia os históricos.\n3. Acesse a máquina movimento utilizando o ssh revelado.','paginas/movimento.php');
