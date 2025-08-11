# Plugin AlpesOne.Campanhas

Este plugin para o Winter CMS permite a criação e exibição de campanhas promocionais ou informativas em páginas dinâmicas, utilizando um sistema baseado em slugs. Ele inclui um componente que busca campanhas no banco de dados e renderiza seções personalizáveis (Seção 1, Seção 2, Seção 3 e Rodapé) com base nos dados configurados.

## Visão Geral

- **Nome**: AlpesOne.Campanhas
- **Descrição**: Exibe uma campanha específica com base no slug fornecido na URL.
- **Autor**: AlpesOne
- **Versão**: 1.0.0 (inicial)
- **Requisitos**: Winter CMS instalado e configurado.

## Funcionalidades

- Busca de campanhas no banco de dados com base no slug.
- Renderização de seções dinâmicas (Seção 1, Seção 2, Seção 3) e rodapé, com suporte a dados JSON.
- Exibição de metadados como título, descrição e status da campanha.
- Suporte a URLs dinâmicas no formato `/campanha/:slug`.

## Estrutura do Projeto

- `Plugin.php`: Arquivo principal do plugin, responsável por registrar componentes, permissões e navegação.
- `Components/CampaignPage.php`: Componente que lida com a lógica de busca e exibição da campanha.
- `Models/Campaign.php`: Modelo que define a estrutura da tabela de campanhas (não incluído no README, mas assumido como existente).
- `pages/campaign.htm`: Template da página CMS para renderizar o componente.

## Instalação

1. **Clonar ou Adicionar o Plugin**:
   - Clone o repositório para a pasta `plugins/alpesone/campanhas` do seu projeto Winter CMS:
     ```bash
     git clone https://github.com/Matheus29lfy/winter-campaigns.git
     ```
   - Ou adicione via Composer (se disponível):
     ```bash
     composer require alpesone/campanhas
     ```

2. **Ativar o Plugin**:
   - Acesse o backend do Winter CMS (`/backend`).
   - Vá para **Settings > Updates & Plugins**.
   - Encontre "AlpesOne.Campanhas" na lista e clique em "Enable".

3. **Configurar o Banco de Dados**:
   - Certifique-se de que a tabela `alpesone_campanhas_campaigns` está criada. Execute as migrações do plugin, se aplicável:
     ```bash
     php artisan winter:up
     ```
   - Adicione campanhas via backend (**Campanhas > Nova Campanha**) ou diretamente no banco.

4. **Limpar Cache**:
   - Após a instalação, limpe o cache para garantir que as alterações sejam aplicadas:
     ```bash
     php artisan cache:clear
     php artisan config:clear
     php artisan route:clear
     php artisan view:clear
     ```

## Configuração

### Página CMS
Crie ou edite a página `campaign.htm` em `themes/demo/pages/` com o seguinte conteúdo:

```php
title = "Campanha"
url = "/campanha/:slug"
layout = "campaign-page"

[campaignPage]
slug = ":slug"
==

{% if not campaignPage.campaign %}
    <div class="alert alert-danger">
        <h3>Campanha não encontrada</h3>
        <p>Slug utilizado: {{ this.param.slug }}</p>
    </div>
{% else %}
{% set campaign = campaignPage.campaign %}
<div class="campaign-container">
    <!-- Cabeçalho -->
    <header class="campaign-header">
        <h1>{{ campaign.name }}</h1>
        {% if campaign.title %}<h2>{{ campaign.title }}</h2>{% endif %}
        {% if campaign.meta_description %}<p class="lead">{{ campaign.meta_description }}</p>{% endif %}
        <div class="campaign-meta">
            <span>Status: {{ campaign.is_active ? 'Ativa' : 'Inativa' }}</span>
            <span>Criada em: {{ campaign.created_at|date('d/m/Y H:i') }}</span>
        </div>
    </header>

    <!-- Seção 1 -->
    {% if campaign.section_1 %}
    <section class="campaign-section section-1">
        <h3>Seção 1</h3>
        {% if campaign.section_1 is iterable %}
            {% for item in campaign.section_1 %}
                <div class="section-item">
                    {% if item.title %}<h4>{{ item.title }}</h4>{% endif %}
                    {% if item.subtitle %}<p>{{ item.subtitle }}</p>{% endif %}
                </div>
            {% endfor %}
        {% else %}
            <pre>{{ campaign.section_1 }}</pre>
        {% endif %}
    </section>
    {% endif %}

    <!-- Seção 2 -->
    {% if campaign.section_2 %}
    <section class="campaign-section section-2">
        <h3>Seção 2</h3>
        {% if campaign.section_2 is iterable %}
            {% for item in campaign.section_2 %}
                <div class="section-item">
                    {% if item.title %}<h4>{{ item.title }}</h4>{% endif %}
                    {% if item.subtitle %}<p>{{ item.subtitle }}</p>{% endif %}
                </div>
            {% endfor %}
        {% else %}
            <pre>{{ campaign.section_2 }}</pre>
        {% endif %}
    </section>
    {% endif %}

    <!-- Seção 3 -->
    {% if campaign.section_3 %}
    <section class="campaign-section section-3">
        <h3>Seção 3</h3>
        {% if campaign.section_3 is iterable %}
            {% for item in campaign.section_3 %}
                <div class="highlight-item">
                    {% if item.title %}<h4>{{ item.title }}</h4>{% endif %}
                    {% if item.description %}<p>{{ item.description }}</p>{% endif %}
                </div>
            {% endfor %}
        {% else %}
            <pre>{{ campaign.section_3 }}</pre>
        {% endif %}
    </section>
    {% endif %}

    <!-- Rodapé -->
    {% if campaign.footer %}
    <footer class="campaign-footer">
        <h3>Rodapé</h3>
        {% if campaign.footer is iterable %}
            {% for item in campaign.footer %}
                <div class="footer-item">
                    {% if item.title %}<h4>{{ item.title }}</h4>{% endif %}
                </div>
            {% endfor %}
        {% else %}
            <pre>{{ campaign.footer }}</pre>
        {% endif %}
    </footer>
    {% endif %}
</div>
{% endif %}
```

- **Notas**:
  - Ajuste o `layout = "campaign-page"` para corresponder ao layout existente no tema (ex.: `themes/demo/layouts/campaign-page.htm`).
  - Certifique-se de que o slug na URL (`/campanha/nova-campanha`) corresponde a uma campanha no banco.

### Componente
O componente `CampaignPage` está configurado para buscar a campanha com base no slug e decodificar os campos JSON (seção_1, seção_2, seção_3, footer). Veja o código em `Components/CampaignPage.php`.

### Modelo
O modelo `Campaign` deve ser configurado para mapear a tabela `alpesone_campanhas_campaigns` com os seguintes campos:
- `id`
- `name`
- `slug`
- `title`
- `meta_description`
- `is_active`
- `section_1` (JSON)
- `section_2` (JSON)
- `section_3` (JSON)
- `footer` (JSON)
- `created_at`
- `updated_at`

Exemplo básico do modelo (`Models/Campaign.php`):
```php
<?php namespace AlpesOne\Campanhas\Models;

use Model;

class Campaign extends Model
{
    protected $table = 'alpesone_campanhas_campaigns';

    protected $jsonable = ['section_1', 'section_2', 'section_3', 'footer'];

    protected $fillable = ['name', 'slug', 'title', 'meta_description', 'is_active', 'section_1', 'section_2', 'section_3', 'footer'];

    public $timestamps = true;
}
```

## Uso

1. **Criar uma Campanha**:
   - Acesse o backend (**Campanhas > Nova Campanha**).
   - Preencha os campos (nome, slug, título, descrição, seções, etc.) e salve.

2. **Acessar a Campanha**:
   - Use a URL no formato `/campanha/[slug]`, por exemplo, `/campanha/nova-campanha`.
   - O sistema exibirá a campanha correspondente, incluindo seções e rodapé, se configurados.

## Solução de Problemas

- **Campanha não encontrada**:
  - Verifique se o slug na URL corresponde a um registro no banco com `is_active = true`.
  - Confirme que a tabela `alpesone_campanhas_campaigns` está populada.

- **Componente não carregado**:
  - Limpe o cache com `php artisan cache:clear`.
  - Verifique se o plugin está ativado em **Settings > Updates & Plugins**.

- **Erros nos Logs**:
  - Consulte `storage/logs/system.log` para mensagens de depuração.
  - Certifique-se de que os logs estão habilitados no ambiente de desenvolvimento.

## Contribuição

- **Reportar Problemas**: Abra uma issue no repositório.
- **Enviar Melhorias**: Envie pull requests com suas alterações.

## Licença

[Especifique a licença, ex.: MIT, GPL, etc.] - Adicione os detalhes da licença aqui.

---

### Notas Adicionais
- Este README assume que o layout `campaign-page.htm` existe no tema e está configurado corretamente.
- Ajuste os caminhos e nomes conforme necessário para refletir o ambiente do seu projeto.
- Teste a funcionalidade após cada alteração para garantir compatibilidade.

Com isso, o plugin deve estar bem documentado para uso e manutenção. Se precisar de ajustes ou mais detalhes, me avise!