<?php
/**
 * Bloco de chamada para a planilha gratuita (download direto, sem cadastro).
 * Uso: render_newsletter_block('artigo:slug-do-post') ou render_newsletter_block('home')
 */
function render_newsletter_block($source, $variant = 'box')
{
    $class = $variant === 'inline' ? 'newsletter-box newsletter-box--inline' : 'newsletter-box';
    ?>
    <div class="<?php echo $class; ?>">
        <div class="newsletter-copy">
            <span class="eyebrow">Planilha grátis</span>
            <h3>Leve a planilha de orçamento pessoal de graça</h3>
            <p>Baixe na hora, sem cadastro. Anote entradas e saídas e veja o saldo do mês.</p>
        </div>
        <p><a class="btn btn-primary" href="/assets/downloads/planilha-orcamento-pessoal.xlsx" download>Baixar planilha</a></p>
    </div>
    <?php
}
