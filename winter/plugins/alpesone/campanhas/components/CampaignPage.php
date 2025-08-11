<?php namespace AlpesOne\Campanhas\Components;

use Cms\Classes\ComponentBase;
use AlpesOne\Campanhas\Models\Campaign;

class CampaignPage extends ComponentBase
{
    public $campaign;

    public function componentDetails()
    {
        return [
            'name' => 'Página da Campanha',
            'description' => 'Exibe uma campanha pelo slug na URL'
        ];
    }

    public function defineProperties()
    {
        return [
            'slug' => [
                'title'       => 'Slug da Campanha',
                'description' => 'Slug usado para buscar a campanha',
                // default recomendado para components (não obrigatório)
                'default'     => '{{ :slug }}',
                'type'        => 'string'
            ]
        ];
    }

    public function onRun()
    {
        // 1) arquivo de debug simples (sempre funciona)
        @file_put_contents('/tmp/campaign_debug.txt', date('c') . " - onRun chamado\n", FILE_APPEND);

        // 2) log via Laravel/Winter (use barra para garantir namespace global)
        \Log::info('[CampaignPage] onRun chamado');

        // 3) dd para ver imediatamente (comente depois)
        // dd('onRun executado');

        // pega o slug (a propriedade da página deve passar ":slug")
        $slug = $this->property('slug');
        \Log::info('[CampaignPage] slug recebido: ' . var_export($slug, true));
        @file_put_contents('/tmp/campaign_debug.txt', date('c') . " - slug: " . print_r($slug, true) . "\n", FILE_APPEND);

        // buscar campaign no banco (se tiver)
        try {
            $this->campaign = Campaign::where('slug', $slug)->first();
        } catch (\Throwable $e) {
            \Log::error('[CampaignPage] erro na query: ' . $e->getMessage());
            @file_put_contents('/tmp/campaign_debug.txt', date('c') . " - erro query: " . $e->getMessage() . "\n", FILE_APPEND);
            $this->campaign = null;
        }

        if (!$this->campaign) {
            \Log::warning('[CampaignPage] campanha não encontrada para slug: ' . $slug);
            @file_put_contents('/tmp/campaign_debug.txt', date('c') . " - campanha não encontrada\n", FILE_APPEND);

            // para teste: popula com dados fictícios para você ver a página renderizada
            $this->campaign = (object)[
                'title' => 'Campanha (teste)',
                'meta_description' => 'Descrição de teste - campanha não encontrada no BD',
                'section_1' => []
            ];
        } else {
            \Log::info('[CampaignPage] campanha encontrada: ' . $this->campaign->id);
            @file_put_contents('/tmp/campaign_debug.txt', date('c') . " - campanha encontrada: id=" . $this->campaign->id . "\n", FILE_APPEND);
        }

        // disponibiliza para a view
        $this->page['campaign'] = $this->campaign;
    }
}
