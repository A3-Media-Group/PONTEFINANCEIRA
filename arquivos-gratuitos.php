<?php
require_once __DIR__ . '/includes/config.php';

$page_title = 'Planilhas e Arquivos Gratuitos para Organizar suas Finanças | Ponte Financeira';
$page_description = 'Baixe gratuitamente planilhas de orçamento pessoal, priorização de dívidas, controle de dividendos e carteira de investimentos.';
$page_url = SITE_URL . '/arquivos-gratuitos.php';
$breadcrumb_json = breadcrumb_schema([
    ['Início', SITE_URL . '/'],
    ['Arquivos Gratuitos', $page_url],
]);
$faq_json = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
        ['@type' => 'Question', 'name' => 'Como acessar os arquivos?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Clique em Baixar ao lado da planilha. Não é preciso cadastro.']],
        ['@type' => 'Question', 'name' => 'Os arquivos são gratuitos?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Sim, todos os arquivos disponíveis aqui podem ser baixados sem custo algum.']],
        ['@type' => 'Question', 'name' => 'Posso compartilhar os arquivos com amigos?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Claro! Fique à vontade para enviar os arquivos para quem quiser — o importante é que eles sejam úteis.']],
        ['@type' => 'Question', 'name' => 'As planilhas funcionam no celular?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Sim, com um aplicativo de planilhas como Excel ou Google Planilhas. Para preencher, o computador é mais confortável.']],
        ['@type' => 'Question', 'name' => 'O que fazer se o arquivo não abrir?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Confira se há um aplicativo de planilhas instalado ou entre em contato pelo site.']],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

include __DIR__ . '/includes/header.php';

$downloads = [
    ['Planilha de Orçamento Pessoal', 'Organize receitas e despesas mensais em um único lugar.', '/assets/downloads/planilha-orcamento-pessoal.xlsx'],
    ['Planilha de Priorização de Dívidas', 'Descubra qual dívida quitar primeiro para economizar mais em juros.', '/assets/downloads/planilha-priorizacao-dividas.xlsx'],
    ['Planilha de Controle de Dividendos', 'Acompanhe os proventos recebidos por seus investimentos ao longo do ano.', '/assets/downloads/planilha-controle-dividendos.xlsx'],
    ['Planilha de Carteira de Investimentos', 'Visualize a composição e o desempenho da sua carteira em um só painel.', '/assets/downloads/planilha-carteira-investimentos.xlsx'],
];
?>

<section class="page-header">
    <div class="container">
        <span class="eyebrow">Downloads</span>
        <h1>Arquivos gratuitos para organizar sua vida financeira</h1>
        <p>Planilhas prontas para usar — sem custo, sem letras miúdas.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="download-grid">
            <?php foreach ($downloads as $d): ?>
            <div class="download-card">
                <div class="file-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M9 13h6M9 17h6"/></svg>
                </div>
                <div>
                    <h3><?php echo htmlspecialchars($d[0]); ?></h3>
                    <p><?php echo htmlspecialchars($d[1]); ?></p>
                </div>
                <a href="<?php echo htmlspecialchars($d[2]); ?>" class="btn btn-ghost" style="margin-left:auto;flex-shrink:0" download>Baixar</a>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="feature" style="margin-bottom:64px">
            <div>
                <span class="eyebrow">Como usar</span>
                <h2>Baixe, abra e preencha</h2>
                <p>Os arquivos são .xlsx e abrem no Excel, no Google Planilhas ou no LibreOffice. Preencha só as células amarelas; os totais são calculados sozinhos. Cada arquivo tem uma aba "Como usar" e linhas de exemplo para apagar.</p>
                <p>Não pedimos cadastro nem e-mail para baixar.</p>
            </div>
            <?php echo picture_tag('/assets/img/downloads.jpg', 'Ilustração representando planilhas e arquivos financeiros gratuitos para download', 560, 420); ?>
        </div>

        <div class="section-head" style="margin: 0 auto 32px; text-align:center; max-width:640px">
            <span class="eyebrow" style="justify-content:center">Dúvidas</span>
            <h2>Perguntas frequentes</h2>
        </div>
        <div class="faq">
            <details class="faq-item" open>
                <summary>Como acessar os arquivos?</summary>
                <p>Clique em Baixar ao lado da planilha. Não é preciso cadastro.</p>
            </details>
            <details class="faq-item">
                <summary>Os arquivos são gratuitos?</summary>
                <p>Sim, todos os arquivos disponíveis aqui podem ser baixados sem custo algum.</p>
            </details>
            <details class="faq-item">
                <summary>Posso compartilhar os arquivos com amigos?</summary>
                <p>Claro! Fique à vontade para enviar os arquivos para quem quiser — o importante é que eles sejam úteis.</p>
            </details>
            <details class="faq-item">
                <summary>As planilhas funcionam no celular?</summary>
                <p>Sim, com um aplicativo de planilhas como Excel ou Google Planilhas. Para preencher, o computador é mais confortável.</p>
            </details>
            <details class="faq-item">
                <summary>O que fazer se o arquivo não abrir?</summary>
                <p>Confira se há um aplicativo de planilhas instalado ou <a href="/contato.php">entre em contato</a>.</p>
            </details>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
