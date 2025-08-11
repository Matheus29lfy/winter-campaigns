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
                'default'     => '{{ :slug }}',
                'type'        => 'string'
            ]
        ];
    }

    public function onRun()
    {
        $slug = $this->property('slug');
        $this->campaign = Campaign::where('slug', $slug)->first();

        if ($this->campaign) {
            // Decodifica automaticamente os campos JSON
            $this->campaign->section_1 = is_string($this->campaign->section_1) ? json_decode($this->campaign->section_1, true) : $this->campaign->section_1;
            $this->campaign->section_2 = is_string($this->campaign->section_2) ? json_decode($this->campaign->section_2, true) : $this->campaign->section_2;
            $this->campaign->section_3 = is_string($this->campaign->section_3) ? json_decode($this->campaign->section_3, true) : $this->campaign->section_3;
            $this->campaign->footer = is_string($this->campaign->footer) ? json_decode($this->campaign->footer, true) : $this->campaign->footer;
        }
    }
}
