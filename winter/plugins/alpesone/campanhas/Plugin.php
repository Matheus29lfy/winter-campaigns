<?php

namespace AlpesOne\Campanhas;

use Backend\Facades\Backend;
use System\Classes\PluginBase;
use AlpesOne\Campanhas\Components\CampaignPage;

class Plugin extends PluginBase
{
    public function pluginDetails(): array
    {
        return [
            'name'        => 'alpesone.campanhas::lang.plugin.name',
            'description' => 'alpesone.campanhas::lang.plugin.description',
            'author'      => 'AlpesOne',
            'icon'        => 'icon-bullhorn'
        ];
    }


    public function registerComponents()
    {
        return [
            CampaignPage::class => 'campaignPage'
        ];
    }

    public function registerPermissions(): array
    {
        return [
            'alpesone.campanhas.campaigns.manage_all' => [
                'tab' => 'Campanhas',
                'label' => 'Gerenciar todas as campanhas',
            ],
        ];
    }

    public function registerNavigation(): array
    {
        return [
            'campanhas' => [
                'label' => 'Campanhas',
                'url'   => Backend::url('alpesone/campanhas/campaign'),
                'icon'  => 'icon-bullhorn',
                'order' => 500,
                'permissions' => ['alpesone.campanhas.campaigns.manage_all'],
                'sideMenu' => [
                    'list' => [
                        'label'       => 'Listar Campanhas',
                        'icon'        => 'icon-list',
                        'url'         => Backend::url('alpesone/campanhas/campaign'),
                        'permissions' => ['alpesone.campanhas.campanhas.manage_all'],
                    ],
                    'create' => [
                        'label'       => 'Nova Campanha',
                        'icon'        => 'icon-plus',
                        'url'         => Backend::url('alpesone/campanhas/campaign/create'),
                        'permissions' => ['alpesone.campanhas.campanhas.manage_all'],
                    ],
                ]
            ],
        ];
    }
}
